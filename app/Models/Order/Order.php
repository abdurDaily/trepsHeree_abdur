<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'package_id',
        'title',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'persons',
        'zip',
        'payment_method',
        'payment_status',
        'transaction_id',
        'subtotal',
        'shipping_cost',
        'total',
        'unique_id',
        'status',   // now boolean
        'remark',
    ];


    // Auto-generate unique_id on creation
    protected static function booted()
    {
        static::creating(function ($order) {
            $order->unique_id = 'ORD-' . strtoupper(Str::random(10));
        });
    }
}
