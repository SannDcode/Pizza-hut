<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $table = 'cart';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'itemName',
        'price',
        'image',
        'quantity',
        'catName',
        'email',
        'total_price',
    ];

    protected $casts = [
        'price' => 'integer',
        'quantity' => 'integer',
        'total_price' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'itemName', 'itemName');
    }
}
