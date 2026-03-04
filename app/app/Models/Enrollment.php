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
        'fail_reason',
        'evaluation_status',
        'final_score',
        'cancel_by',
        'note',
        'course_session_id',
        'username',
        'certificate_status',
        'certificate_date',
    ];
    protected $casts = [
        'registration_date' => 'datetime',
        'final_score' => 'decimal:2',
    ];
        // map ตัวเลข → ข้อความ
    public const REG_STATUS = [
        1 => 'สำเร็จ',
        2 => 'รอตรวจสอบ',
        3 => 'ยกเลิก',
    ];

    // ใช้ใน Blade
    public function getRegistrationStatusTextAttribute()
    {
        return self::REG_STATUS[$this->registration_status] ?? '-';
    }
    /**
     * Enrollment belongs to CourseSession
     */
public function courseSession()
    {
        return $this->belongsTo(
            CourseSession::class,
            'course_session_id',
            'course_session_id'
        );
    }

    /**
     * Enrollment belongs to User
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'username',
            'username'
        );
    }

    public function attendances()
    {
        return $this->hasMany(
            CourseAttendance::class,
            'enrollment_id',
            'enrollment_id'
        );
    }
        // Enrollment -> Course
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function userInformation()
    {
        return $this->belongsTo(UserInformation::class, 'username', 'username');
    }

    public function certificate()
    {
        // เชื่อมแบบ 1 ต่อ 1
        return $this->hasOne(Certificate::class, 'enrollment_id', 'enrollment_id');
    }
public function getCancelByTextAttribute()
{
    $locale = app()->getLocale();

    $map = [
        'user' => $locale === 'th' ? 'คุณ' : 'Me',
        'admin' => $locale === 'th' ? 'อาจารย์' : 'Instructor ',
        'system' => $locale === 'th' ? 'เจ้าหน้าที่' : 'Staff',
    ];

    return $map[$this->cancel_by] ?? $this->cancel_by ?? '-';
}


}
