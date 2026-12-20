<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    protected $table = 'menuitem';

    protected $primaryKey = 'itemId';

    public const CREATED_AT = 'dateCreated';

    public const UPDATED_AT = 'updatedDate';

    protected $fillable = [
        'itemName',
        'catName',
        'price',
        'status',
        'description',
        'image',
        'is_popular',
    ];

    protected $casts = [
        'price' => 'integer',
        'is_popular' => 'boolean',
        'dateCreated' => 'datetime',
        'updatedDate' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'catName', 'catName');
    }
}
