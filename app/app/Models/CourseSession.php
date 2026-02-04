<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSession extends Model
{
    protected $table = 'CourseSession';
    protected $primaryKey = 'course_session_id';
    protected $casts = [
        'session_start_datetime' => 'datetime',
        'session_end_datetime' => 'datetime',
    ];
        protected $dates = [
        'session_start_datetime',
        'session_end_datetime',
    ];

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
        'check_num',
        'lecturer_name',
        'cancellation_deadline_days',
        'seats_total',
        'auto_close_if_full',
        'auto_approve_registration',
        'created_at',
        'deleted_at',
        'course_id',
        'location_id',
        'uuid',
        'image_path',
    ];

    /**
     * กำหนดความสัมพันธ์: CourseSession belongs to a Course
     */
    public function course()
    {
        // 'course_id' คือชื่อ Foreign Key ในตาราง CourseSession (ตารางปัจจุบัน)
        // 'course_id' คือชื่อ Primary Key ในตาราง Course ที่อ้างอิงถึง (ไม่จำเป็นต้องระบุถ้าใช้ convention)
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }

    public function locations()
    {
        // 1. Location::class คือ Model ที่เกี่ยวข้อง
        // 2. 'CourseSessionLocation' คือชื่อตารางตัวกลาง (Pivot Table)
        // 3. 'course_session_id' คือ Foreign Key ของตาราง CourseSession ในตาราง Pivot
        // 4. 'location_id' คือ Foreign Key ของตาราง Location ในตาราง Pivot
        return $this->belongsToMany(
            Location::class,
            'CourseSessionLocation', // ชื่อตารางตัวกลาง
            'course_session_id',
            'location_id'
        )->withPivot('start_datetime', 'end_datetime'); // ถ้าตารางตัวกลางมีคอลัมน์อื่นที่ต้องการใช้งาน
    }

    public function enrollments()
    {
        return $this->hasMany(
            Enrollment::class,
            'course_session_id',   // FK ใน enrollment
            'course_session_id'    // PK ของ course_sessions
        );
    }

    public function approvedEnrollments()
    {
        return $this->hasMany(Enrollment::class, 'course_session_id')
            ->where('registration_status', 1);
    }

    public function checkPoints() 
    {
        return $this->hasMany(SessionCheckPoint::class, 'course_session_id', 'course_session_id')
                ->orderBy('sequence_number', 'asc');
    }

    // สร้าง Accessor สำหรับคำนวณ % ผู้ผ่านการอบรม
    public function getCompletionPercentageAttribute()
    {
        // 1. ดึงค่าจำนวนคน (ใส่ ?? 0 กันไว้กรณีไม่ได้เรียก withCount มา)
        $approved = $this->approved_enrollments_count ?? 0;
        $passed = $this->passed_enrollments_count ?? 0;

        // 2. ป้องกันการหารด้วย 0 (Division by zero)
        if ($approved == 0) {
            return 0;
        }

        // 3. คำนวณสูตร: (ผ่าน / ทั้งหมด) * 100
        $percentage = ($passed / $approved) * 100;

        // 4. คืนค่าเป็นทศนิยม 2 ตำแหน่ง (หรือจะส่งกลับเป็น int ก็ได้)
        return number_format($percentage, 2); 
    }

    public function updateRegistrationStatus()
    {
        // ตรวจสอบว่าวันนี้เลยวันสิ้นสุดการลงทะเบียน (registration_end_datetime) หรือยัง
        // และสถานะปัจจุบันยังเปิดอยู่ (open) หรือไม่
        if (now()->gt($this->registration_end_datetime) && $this->session_status == 'open') {
            $this->update(['session_status' => 'close']);
        }
}
}