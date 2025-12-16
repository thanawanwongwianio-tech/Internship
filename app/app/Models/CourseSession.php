<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSession extends Model
{
    protected $table = 'CourseSession';
    protected $primaryKey = 'course_session_id';
    
    public $timestamps = false;

    protected $fillable = [
        'course_session_id',
        'session_start_datetime',
        'session_end_datetime',
        'registration_start_datetime',
        'registration_end_datetime',
        'session_status',
        'online_link',
        'attendance_check',
        'lecturer_name',
        'cancellation_deadline_days',
        'seats_total',
        'auto_close_if_full',
        'auto_approve_registration',
        'created_at',
        'deleted_at',
        'course_id',
    ];
}
