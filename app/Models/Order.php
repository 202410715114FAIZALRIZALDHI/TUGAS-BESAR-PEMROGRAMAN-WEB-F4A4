<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'total_amount',
        'shipping_address',
        'payment_method',
        'payment_proof',
        'payment_status',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    /**
     * Buyer yang membuat pesanan.
     */
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Detail produk dalam pesanan.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Data pembayaran order.
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Review yang dibuat berdasarkan order ini.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}