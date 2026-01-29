<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'city',
        'address',
        'notes',
        'payment_method',
        'subtotal',
        'vat',
        'total',
        'transaction_id',
        'qr_code',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
