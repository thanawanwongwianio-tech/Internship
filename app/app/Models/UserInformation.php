<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInformation extends Model
{
    use HasFactory, SoftDeletes;

    // ชื่อตารางใน Database
    protected $table = 'UserInformation';

    // Primary Key ของตารางนี้
    protected $primaryKey = 'user_information_id';

    // ปิด Timestamp มาตรฐาน (เพราะไม่มี created_at/updated_at ในตารางนี้ หรือมีแค่ deleted_at)
    public $timestamps = false;

    // ฟิลด์ที่อนุญาตให้บันทึกได้
    protected $fillable = [
        'title',            // คำนำหน้า
        'firstname',        // ชื่อจริง
        'lastname',         // นามสกุล
        'phone_number',     // เบอร์โทร
        'institute',        // สถาบัน/องค์กร (สำหรับคนนอก)
        'contact_address',  // ที่อยู่
        'username',         // FK เชื่อมกับตาราง User
        'faculty_id',       // FK คณะ (สำหรับคนใน)
        'department_id',    // FK สาขา/หน่วยงาน (สำหรับคนใน)
    ];

    /**
     * ความสัมพันธ์กลับไปหา User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }
}