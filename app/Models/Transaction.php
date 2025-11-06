<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
     protected $fillable = [
        'user_id',
        'customer_order_id',
        'order_id',
        'payment_id',
        'signature',
        'mode',
        'status',

    ];

    public function user()
        {
            return $this->belongsTo(User::class);
        }

    // Transaction belongs to a Customer Order
    public function customerOrder()
        {
            return $this->belongsTo(CustomerOrder::class, 'customer_order_id', 'id');
        }
}
