<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Order extends Model {
    const LABELS = [
        'pending_payment' => 'Menunggu pembayaran',
        'waiting_confirmation' => 'Menunggu konfirmasi',
        'approved' => 'Pesanan disetujui, sudah dapat diambil',
        'rejected' => 'Pesanan ditolak',
        'returned' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    protected $fillable = ['user_id', 'code', 'start_date', 'end_date', 'total', 'status', 'qr_url', 'qr_string', 'doku_reference_no', 'expires_at', 'paid_at'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'expires_at' => 'datetime', 'paid_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function label(): string { return self::LABELS[$this->status] ?? $this->status; }

    // Stok yang sedang "tertahan": sudah dibayar/disetujui, atau menunggu bayar dan belum kedaluwarsa
    public function scopeHolding(Builder $q) {
        return $q->where(fn ($q) => $q->whereIn('status', ['waiting_confirmation', 'approved'])
            ->orWhere(fn ($q) => $q->where('status', 'pending_payment')->where('expires_at', '>', now())));
    }

    // Apply status received from DOKU notifications or status inquiries.
    public function syncFrom(array $d): void {
        $statuses = array_map('strtoupper', array_filter([
            data_get($d, 'transaction.status'),
            $d['latestTransactionStatus'] ?? null,
            $d['transactionStatusDesc'] ?? null,
        ], 'is_string'));

        if (in_array('SUCCESS', $statuses, true)) {
            $n = static::where('id', $this->id)->whereIn('status', ['pending_payment', 'cancelled'])
                ->update(['status' => 'waiting_confirmation', 'paid_at' => now()]);
            $this->refresh();
            if ($n) $this->notifyAdmin();
        } elseif (count(array_intersect($statuses, ['FAILED', 'EXPIRED'])) > 0) {
            static::where('id', $this->id)->where('status', 'pending_payment')->update(['status' => 'cancelled']);
            $this->refresh();
        }
    }

    public function notifyAdmin(): void {
        $tok = config('services.telegram.bot_token'); $chat = config('services.telegram.chat_id');
        if (! $tok || ! $chat) return;
        try {
            Http::post("https://api.telegram.org/bot{$tok}/sendMessage", ['chat_id' => $chat, 'text' =>
                "🔔 Pesanan baru sudah dibayar\nKode: {$this->code}\nPenyewa: {$this->user->name}\nTotal: Rp" . number_format($this->total, 0, ',', '.') .
                "\nTanggal: {$this->start_date->format('d M')} - {$this->end_date->format('d M Y')}\nSilakan konfirmasi di dashboard admin."]);
        } catch (\Throwable) {}
    }
}
