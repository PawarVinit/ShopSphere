<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'payment_status',
        'shipping_address',
    ];

    // Order belongs to a customer
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Order has multiple order items
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}