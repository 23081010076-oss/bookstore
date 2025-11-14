<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'shipping_address',
        'payment_status',
        'payment_method',
        'payment_proof',
        'payment_date',
        'payment_notes',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    public function isVerified()
    {
        return $this->payment_status === 'verified';
    }

    public function needsPayment()
    {
        return $this->payment_status === 'unpaid';
    }
}
