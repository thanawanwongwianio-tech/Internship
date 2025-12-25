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

    /**
     * ความสัมพันธ์: Location belongs to many CourseSessions
     */
    public function courseSessions()
    {
        // 1. CourseSession::class คือ Model ที่เกี่ยวข้อง
        // 2. 'CourseSessionLocation' คือชื่อตารางตัวกลาง (Pivot Table)
        // 3. 'location_id' คือ Foreign Key ของตาราง Location ในตาราง Pivot
        // 4. 'course_session_id' คือ Foreign Key ของตาราง CourseSession ในตาราง Pivot
        return $this->belongsToMany(
            CourseSession::class, 
            'CourseSessionLocation', // สมมติชื่อตารางตัวกลาง
            'location_id',
            'course_session_id'
        );
    }
}
