<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Equipment extends Model {
    const CATEGORIES = ['kamera', 'lighting', 'lensa', 'tripod', 'grip'];
    protected $table = 'equipment';
    protected $fillable = ['name', 'category', 'stock', 'price_per_day', 'description', 'image'];

    public function imageUrl(): ?string { return $this->image ? route('media', basename($this->image)) : null; }

    public function orderItems() { return $this->hasMany(OrderItem::class); }

    public function availableOn(string $d): int {
        $used = $this->orderItems()->whereHas('order', fn ($q) => $q->holding()
            ->whereDate('start_date', '<=', $d)->whereDate('end_date', '>=', $d))->sum('qty');
        return max(0, $this->stock - $used);
    }

    public function availableBetween(string $s, string $e): int {
        $min = $this->stock;
        for ($d = Carbon::parse($s); $d->lte(Carbon::parse($e)); $d->addDay())
            $min = min($min, $this->availableOn($d->toDateString()));
        return $min;
    }
}
