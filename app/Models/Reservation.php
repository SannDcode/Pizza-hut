<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';

    protected $primaryKey = 'reservation_id';

    public const CREATED_AT = 'reservedAt';

    public const UPDATED_AT = null;

    protected $fillable = [
        'email',
        'name',
        'contact',
        'noOfGuests',
        'reservedTime',
        'reservedDate',
        'status',
    ];
}
