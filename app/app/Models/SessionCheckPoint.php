<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionCheckPoint extends Model
{
    protected $table = 'SessionCheckPoint';
    protected $primaryKey = 'check_point_id';
    public $timestamps = false;

    protected $fillable = [
        'course_session_id',
        'sequence_number',
        'qr_secret_key',
        'qr_duration_minutes',
        'qr_start_datetime',
        'qr_end_datetime',
    ];

    // 👇 เพิ่มส่วนนี้เข้าไปครับ
    protected $casts = [
        'qr_start_datetime' => 'datetime',
        'qr_end_datetime' => 'datetime',
    ];

    public function courseSession()
    {
        return $this->belongsTo(CourseSession::class, 'course_session_id', 'course_session_id');
    }
}