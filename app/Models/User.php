<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'email';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = 'dateCreated';

    public const UPDATED_AT = null;

    protected $fillable = [
        'email',
        'firstName',
        'lastName',
        'contact',
        'password',
        'profile_image',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'dateCreated' => 'datetime',
    ];

    public function getFullNameAttribute(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class, 'email', 'email');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'email', 'email');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'email', 'email');
    }
}
