<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'Enrollment';
    protected $primaryKey = 'enrollment_id';
    public $timestamps = false;

    protected $fillable = [
        'enrollment_id',
        'registration_date',
        'registration_status',
        'completion_status',
        'evaluation_status',
        'final_score',
        'course_session_id',
        'username',
    ];
}
