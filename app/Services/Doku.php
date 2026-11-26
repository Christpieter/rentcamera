<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use RuntimeException;

class Doku
{
    private const GENERATE_QRIS_PATH = '/snap-adapter/b2b/v1.0/qr/qr-mpm-generate';
    private const QUERY_QRIS_PATH = '/snap-adapter/b2b/v1.0/qr/qr-mpm-query';

    private static function baseUrl(): string
    {
        return config('services.doku.production')
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com';
    }

    public static function checkConnection(): array
    {
        Cache::forget('doku.b2b_access_token');
        self::accessToken();

        return ['ok' => true, 'msg' => 'Koneksi DOKU berhasil.'];
    }

    public static function generateQris(Order $order): array
    {
        $postalCode = self::requiredConfig('postal_code');
        $terminalId = self::requiredConfig('terminal_id');

        if (! preg_match('/^\d{5}$/', $postalCode)) {
            throw new RuntimeException('DOKU_POSTAL_CODE must contain exactly five digits.');
        }

        if (! preg_match('/^[A-Za-z0-9]{3,16}$/', $terminalId)) {
            throw new RuntimeException('DOKU_TERMINAL_ID must contain 3 to 16 alphanumeric characters.');
        }

        $response = self::send(self::GENERATE_QRIS_PATH, [
            'partnerReferenceNo' => $order->code,
            'amount' => [
                'value' => number_format($order->total, 2, '.', ''),
                'currency' => 'IDR',
            ],
            'merchantId' => self::requiredConfig('merchant_id'),
            'terminalId' => $terminalId,
            'validityPeriod' => $order->expires_at->toIso8601String(),
            'additionalInfo' => [
                'postalCode' => $postalCode,
                'feeType' => '1',
            ],
        ]);

        if (
            ! str_starts_with((string) ($response['responseCode'] ?? ''), '200')
            || empty($response['qrContent'])
            || empty($response['referenceNo'])
        ) {
            Log::error('DOKU QRIS response is missing required fields', [
                'order_code' => $order->code,
                'response_code' => $response['responseCode'] ?? null,
            ]);

            throw new RuntimeException('DOKU did not return a QRIS code.');
        }

        return $response;
    }

    public static function status(Order $order): array
    {
        if (! $order->doku_reference_no) {
            throw new RuntimeException('DOKU reference number is missing for this order.');
        }

        return self::send(self::QUERY_QRIS_PATH, [
            'originalReferenceNo' => $order->doku_reference_no,
            'originalPartnerReferenceNo' => $order->code,
            'serviceCode' => '47',
            'merchantId' => self::requiredConfig('merchant_id'),
        ]);
    }

    public static function verifyNotification(Request $request): bool
    {
        $clientId = trim((string) $request->header('Client-Id'));
        $requestId = trim((string) $request->header('Request-Id'));
        $timestamp = trim((string) $request->header('Request-Timestamp'));
        $providedSignature = trim((string) $request->header('Signature'));
        $configuredClientId = trim((string) config('services.doku.client_id'));
        $clientSecret = trim((string) config('services.doku.client_secret'));

        if (
            $clientId === ''
            || $requestId === ''
            || $timestamp === ''
            || $providedSignature === ''
            || $configuredClientId === ''
            || $clientSecret === ''
            || ! hash_equals($configuredClientId, $clientId)
        ) {
            return false;
        }

        $digest = base64_encode(hash('sha256', $request->getContent(), true));
        $providedDigest = trim((string) $request->header('Digest', $digest));

        if (! hash_equals($digest, $providedDigest)) {
            return false;
        }

        $stringToSign = implode("\n", [
            'Client-Id:' . $clientId,
            'Request-Id:' . $requestId,
            'Request-Timestamp:' . $timestamp,
            'Request-Target:' . $request->getPathInfo(),
            'Digest:' . $digest,
        ]);
        $expectedSignature = 'HMACSHA256=' . base64_encode(hash_hmac(
            'sha256',
            $stringToSign,
            $clientSecret,
            true,
        ));

        return hash_equals($expectedSignature, $providedSignature);
    }

    private static function send(string $path, array $body): array
    {
        $json = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $timestamp = now()->format('Y-m-d\TH:i:sP');
        $externalId = now()->format('YmdHisv') . random_int(1000, 9999);
        $token = self::accessToken();
        $stringToSign = implode(':', [
            'POST',
            $path,
            $token,
            hash('sha256', $json),
            $timestamp,
        ]);
        $signature = base64_encode(hash_hmac(
            'sha512',
            $stringToSign,
            self::requiredConfig('client_secret'),
            true,
        ));

        $response = Http::acceptJson()
            ->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'X-PARTNER-ID' => self::requiredConfig('client_id'),
                'X-EXTERNAL-ID' => $externalId,
                'X-TIMESTAMP' => $timestamp,
                'X-SIGNATURE' => $signature,
                'CHANNEL-ID' => 'H2H',
            ])
            ->withBody($json, 'application/json')
            ->timeout(30)
            ->post(self::baseUrl() . $path);

        $result = $response->json();

        if (
            ! $response->successful()
            || ! is_array($result)
            || ! str_starts_with((string) ($result['responseCode'] ?? ''), '200')
        ) {
            Log::error('DOKU QRIS API request failed', [
                'path' => $path,
                'http_status' => $response->status(),
                'response_code' => is_array($result) ? ($result['responseCode'] ?? null) : null,
            ]);

            throw new RuntimeException('DOKU QRIS request failed with HTTP ' . $response->status() . '.');
        }

        return $result;
    }

    private static function accessToken(): string
    {
        return Cache::remember('doku.b2b_access_token', now()->addMinutes(14), function (): string {
            $clientId = self::requiredConfig('client_id');
            $privateKey = self::requiredConfig('private_key');
            $privateKey = str_replace('\\n', "\n", $privateKey);
            $timestamp = now()->utc()->format('Y-m-d\TH:i:s\Z');
            $key = openssl_pkey_get_private($privateKey);

            if ($key === false || ! openssl_sign($clientId . '|' . $timestamp, $signature, $key, OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Unable to sign the DOKU access-token request. Check DOKU_PRIVATE_KEY.');
            }

            $response = Http::acceptJson()
                ->withHeaders([
                    'X-CLIENT-KEY' => $clientId,
                    'X-TIMESTAMP' => $timestamp,
                    'X-SIGNATURE' => base64_encode($signature),
                ])
                ->asJson()
                ->timeout(30)
                ->post(self::baseUrl() . '/authorization/v1/access-token/b2b', [
                    'grantType' => 'client_credentials',
                ]);

            $result = $response->json();
            $token = is_array($result) ? ($result['accessToken'] ?? null) : null;

            if (! $response->successful() || ! is_string($token) || $token === '') {
                Log::error('DOKU access-token request failed', [
                    'http_status' => $response->status(),
                    'response_code' => is_array($result) ? ($result['responseCode'] ?? null) : null,
                ]);

                throw new RuntimeException('Unable to obtain a DOKU access token.');
            }

            return $token;
        });
    }

    private static function requiredConfig(string $key): string
    {
        $value = trim((string) config('services.doku.' . $key));

        if ($value === '') {
            throw new RuntimeException('DOKU_' . strtoupper($key) . ' is not configured.');
        }

        return $value;
    }
}
