<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuCategory extends Model
{
    protected $table = 'menucategory';

    protected $primaryKey = 'catId';

    public const CREATED_AT = 'dateCreated';

    public const UPDATED_AT = null;

    protected $fillable = [
        'catName',
    ];

    protected $casts = [
        'dateCreated' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'catName', 'catName');
    }
}
