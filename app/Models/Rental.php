<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model {
    protected $fillable = ['user_id', 'equipment_id', 'qty', 'start_date', 'end_date', 'status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
    public function user() { return $this->belongsTo(User::class); }
    public function equipment() { return $this->belongsTo(Equipment::class); }
}
