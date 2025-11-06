<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerOrder extends Model
{
    protected $fillable = [
        'user_id',
        'subtotal',
        'discount',
        'tax',
        'total',
        'name',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'landmark',
        'zip',
        'status',
        'is_shipping_different'
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Order Items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'customer_order_id', 'id');
    }

    // Relationship with Transaction
    public function transaction()
    {
        // Explicitly mention foreign key and local key to avoid any mismatch
        return $this->hasOne(Transaction::class, 'customer_order_id', 'id');
    }
}
