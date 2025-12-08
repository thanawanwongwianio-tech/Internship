<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'Location';
    protected $primaryKey = 'location_id';
    public $timestamps = false;

    protected $fillable = [
        'location_id',
        'location_type',
        'room_name',
        'floor',
        'is_active',
        'created_at',
        'deleted_at',
    ];
}
