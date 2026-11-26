<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model {
    protected $fillable = ['order_id', 'equipment_id', 'qty', 'price'];
    public function order() { return $this->belongsTo(Order::class); }
    public function equipment() { return $this->belongsTo(Equipment::class); }
}
