<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = [
        'user_id', 'branch_id', 'order_type', 'subtotal', 'delivery_fee',
        'total', 'status', 'order_number', 'pickup_code'
    ];

    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function branch() { return $this->belongsTo(Branch::class); } // Nullable for delivery
}
