<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Order};
use App\Services\Doku;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderController extends Controller {
    public function checkout() {
        $c = CartController::summary();
        abort_if(! $c['lines'], 404);
        if ($c['days'] > 30) return back()->withErrors(['d' => 'Maksimal sewa 30 hari.']);

        $order = DB::transaction(function () use ($c) {
            Equipment::whereIn('id', collect($c['lines'])->pluck('eq.id'))->lockForUpdate()->get();
            foreach ($c['lines'] as $l)
                if ($l['eq']->availableBetween($c['s'], $c['e']) < $l['qty']) return null;
            $o = Order::create(['user_id' => auth()->id(), 'code' => 'FR-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'start_date' => $c['s'], 'end_date' => $c['e'], 'total' => $c['total'], 'expires_at' => now()->addMinutes(15)]);
            foreach ($c['lines'] as $l)
                $o->items()->create(['equipment_id' => $l['eq']->id, 'qty' => $l['qty'], 'price' => $l['eq']->price_per_day]);
            return $o;
        });
        if (! $order) return back()->withErrors(['stok' => 'Stok tidak cukup untuk tanggal tersebut. Kurangi jumlah atau ubah tanggal.']);
        try {
            $response = Doku::generateQris($order);
        } catch (\RuntimeException|ConnectionException $e) {
            Log::error('DOKU QRIS creation failed', [
                'order_code' => $order->code,
                'message' => $e->getMessage(),
            ]);
            $order->update(['status' => 'cancelled']);

            return back()->withErrors([
                'doku' => 'Gagal membuat pembayaran QRIS DOKU. Periksa konfigurasi DOKU dan log aplikasi.',
            ]);
        }

        $order->update([
            'qr_string' => $response['qrContent'],
            'doku_reference_no' => $response['referenceNo'],
        ]);

session()->forget('cart');

return redirect()->route('orders.show', $order);
    }

    private function authorizeOrder(Order $o): void {
        abort_unless($o->user_id === auth()->id() || auth()->user()->role === 'admin', 403);
    }

    public function show(Order $order) {
        $this->authorizeOrder($order);
        return view('orders.show', ['order' => $order->load('items.equipment')]);
    }

    public function status(Order $order) {
        $this->authorizeOrder($order);
        if ($order->status === 'pending_payment' && $order->doku_reference_no) {
            try {
                $order->syncFrom(Doku::status($order));
            } catch (\RuntimeException|ConnectionException $e) {
                Log::warning('DOKU payment status inquiry failed', [
                    'order_code' => $order->code,
                    'message' => $e->getMessage(),
                ]);
            }
        }
        return ['status' => $order->status, 'label' => $order->label()];
    }

    // DOKU HTTP notification endpoint.
    public function notify(Request $r) {
        abort_unless(Doku::verifyNotification($r), 403);

        $d = $r->all();
        $code = data_get($d, 'order.invoice_number')
            ?? $d['partnerReferenceNo']
            ?? $d['originalPartnerReferenceNo']
            ?? null;
        abort_unless(is_string($code) && $code !== '', 422);
        $o = Order::where('code', $code)->firstOrFail();

        $amount = data_get($d, 'order.amount.value')
            ?? data_get($d, 'order.amount')
            ?? data_get($d, 'amount.value')
            ?? $d['amount']
            ?? null;
        if (is_float($amount) && is_finite($amount) && floor($amount) === $amount) {
            $amount = (string) (int) $amount;
        } elseif (is_string($amount) || is_int($amount)) {
            $amount = (string) $amount;
        } else {
            $amount = '';
        }
        abort_unless(
            preg_match('/^\d+(?:\.00)?$/D', $amount) === 1
            && (int) explode('.', $amount)[0] === (int) $o->total,
            422,
        );

        $o->syncFrom($d);
        return response()->json(['ok' => true]);
    }
}
