<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseAttendance extends Model
{
    protected $table = 'CourseAttendance';
    protected $primaryKey = ['enrollment_id', 'check_point_id'];
    public $incrementing = false;
    public $timestamps = false;

    // ปกติ Eloquent ไม่รองรับ Composite PK แบบ built-in สำหรับการค้นหาบางคำสั่ง
    // แต่สามารถใช้การบันทึกแบบนี้ได้
    protected $fillable = ['enrollment_id', 'check_point_id', 'timestamp', 'check_status'];
}