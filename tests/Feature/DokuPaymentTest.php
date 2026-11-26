<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DokuPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.doku.client_id' => 'test-client-id',
            'services.doku.client_secret' => 'test-client-secret',
            'services.telegram.bot_token' => null,
            'services.telegram.chat_id' => null,
        ]);
        Cache::forget('doku.b2b_access_token');
    }

    public function test_valid_doku_notification_marks_the_order_paid_once(): void
    {
        $order = $this->pendingOrder();
        $body = json_encode([
            'partnerReferenceNo' => $order->code,
            'amount' => ['value' => '12500.00', 'currency' => 'IDR'],
            'transaction' => ['status' => 'SUCCESS'],
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $headers = $this->notificationHeaders($body);

        $this->call('POST', '/doku/notification', [], [], [], $headers, $body)
            ->assertOk()
            ->assertJson(['ok' => true]);
        $this->call('POST', '/doku/notification', [], [], [], $headers, $body)
            ->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'waiting_confirmation',
        ]);
        $this->assertNotNull($order->fresh()->paid_at);
    }

    public function test_invalid_doku_notification_signature_is_rejected(): void
    {
        $order = $this->pendingOrder();
        $body = json_encode([
            'partnerReferenceNo' => $order->code,
            'amount' => ['value' => '12500.00', 'currency' => 'IDR'],
            'transaction' => ['status' => 'SUCCESS'],
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $headers = $this->notificationHeaders($body);
        $headers['HTTP_SIGNATURE'] = 'HMACSHA256=invalid';

        $this->call('POST', '/doku/notification', [], [], [], $headers, $body)
            ->assertForbidden();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending_payment',
        ]);
    }

    public function test_qris_generation_uses_the_doku_snap_request(): void
    {
        $privateKey = $this->privateKey();
        config([
            'services.doku.private_key' => $privateKey,
            'services.doku.merchant_id' => 'merchant-test',
            'services.doku.terminal_id' => 'terminal01',
            'services.doku.postal_code' => '12345',
            'services.doku.production' => false,
        ]);

        Http::fakeSequence()
            ->push([
                'accessToken' => 'test-access-token',
                'expiresIn' => 900,
            ])
            ->push([
                'responseCode' => '2004700',
                'referenceNo' => 'doku-reference',
                'partnerReferenceNo' => 'FR-TEST-ORDER',
                'qrContent' => '000201010212...',
            ]);

        $order = $this->pendingOrder('FR-TEST-ORDER');
        $result = \App\Services\Doku::generateQris($order);

        $this->assertSame('doku-reference', $result['referenceNo']);
        $this->assertSame('000201010212...', $result['qrContent']);
        $publicKey = openssl_pkey_get_details(openssl_pkey_get_private($privateKey))['key'];
        Http::assertSent(fn ($request) => str_ends_with(
            $request->url(),
            '/authorization/v1/access-token/b2b',
        ) && openssl_verify(
            'test-client-id|' . $request->header('X-TIMESTAMP')[0],
            base64_decode($request->header('X-SIGNATURE')[0], true),
            $publicKey,
            OPENSSL_ALGO_SHA256,
        ) === 1);
        Http::assertSent(fn ($request) => str_ends_with(
            $request->url(),
            '/snap-adapter/b2b/v1.0/qr/qr-mpm-generate',
        ) && $request->data()['partnerReferenceNo'] === $order->code
            && $request->data()['amount']['value'] === '12500.00'
            && $request->header('Authorization') === ['Bearer test-access-token']
            && $request->header('CHANNEL-ID') === ['H2H']
            && $request->header('X-SIGNATURE')[0] === base64_encode(hash_hmac(
                'sha512',
                implode(':', [
                    'POST',
                    '/snap-adapter/b2b/v1.0/qr/qr-mpm-generate',
                    'test-access-token',
                    hash('sha256', $request->body()),
                    $request->header('X-TIMESTAMP')[0],
                ]),
                'test-client-secret',
                true,
            )));
    }

    private function pendingOrder(string $code = 'FR-TEST-ORDER'): Order
    {
        $user = User::factory()->create();

        return Order::create([
            'user_id' => $user->id,
            'code' => $code,
            'start_date' => today(),
            'end_date' => today(),
            'total' => 12500,
            'status' => 'pending_payment',
            'expires_at' => now()->addMinutes(15),
        ]);
    }

    private function privateKey(): string
    {
        $key = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'private_key_bits' => 2048,
        ]);
        $this->assertNotFalse($key);
        $this->assertTrue(openssl_pkey_export($key, $privateKey));

        return $privateKey;
    }

    private function notificationHeaders(string $body): array
    {
        $requestId = 'test-request-id';
        $timestamp = now()->utc()->format('Y-m-d\TH:i:s\Z');
        $digest = base64_encode(hash('sha256', $body, true));
        $stringToSign = implode("\n", [
            'Client-Id:test-client-id',
            'Request-Id:' . $requestId,
            'Request-Timestamp:' . $timestamp,
            'Request-Target:/doku/notification',
            'Digest:' . $digest,
        ]);
        $signature = 'HMACSHA256=' . base64_encode(hash_hmac(
            'sha256',
            $stringToSign,
            'test-client-secret',
            true,
        ));

        return [
            'HTTP_CLIENT_ID' => 'test-client-id',
            'HTTP_REQUEST_ID' => $requestId,
            'HTTP_REQUEST_TIMESTAMP' => $timestamp,
            'HTTP_DIGEST' => $digest,
            'HTTP_SIGNATURE' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ];
    }
}
