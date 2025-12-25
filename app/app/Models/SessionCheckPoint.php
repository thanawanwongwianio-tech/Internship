<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionCheckPoint extends Model
{
    protected $table = 'SessionCheckPoint';
    protected $primaryKey = 'check_point_id';
    public $timestamps = false;
}