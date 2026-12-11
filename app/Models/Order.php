<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'food_id',
        'qty',
        'total',
        'pickup_code',
        'status',
        'midtrans_order_id',
        'snap_token',
        'snap_redirect_url',
        'payment_status',
        'payment_type',
        'midtrans_transaction_id',
        'paid_at',
        'midtrans_payload'
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'midtrans_payload' => 'array',
        ];
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}