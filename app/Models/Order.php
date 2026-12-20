<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $table = 'orders';

    protected $primaryKey = 'order_id';

    public const CREATED_AT = 'order_date';

    public const UPDATED_AT = null;

    protected $fillable = [
        'email',
        'firstName',
        'lastName',
        'phone',
        'address',
        'pmode',
        'payment_status',
        'sub_total',
        'grand_total',
        'order_status',
        'cancel_reason',
        'note',
    ];

    protected $casts = [
        'sub_total' => 'float',
        'grand_total' => 'float',
        'order_date' => 'datetime',
    ];

    public function getCustomerNameAttribute(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getDeliveryFeeAttribute(): float
    {
        return max(0, (float) $this->grand_total - (float) $this->sub_total);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'order_id', 'order_id');
    }
}
