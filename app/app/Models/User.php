<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // ใช้แบบนี้เพื่อให้ Login ได้
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes; // ลบแบบกู้คืนได้ และบันทึกเวลาใน deleted_at

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;
    protected $table = 'User';
    protected $primaryKey = 'username';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    const CREATED_AT = 'created_at';
    // const UPDATED_AT = null; // ไม่มี updated_at

    protected $fillable = [
        'username',     
        'email',        
        'password',     
        'is_internal',  // 1=ภายใน, 0=ภายนอก
        'role_id',     
    ];

     // ถูกซ่อนเมื่อแปลงเป็น JSON (เพื่อความปลอดภัย)
    protected $hidden = [
        'password',
    ];

    //แปลงประเภทข้อมูลอัตโนมัติ Casting
    protected $casts = [
        'password' => 'hashed', // เข้ารหัส Password ให้อัตโนมัติเมื่อ Save
        'is_internal' => 'boolean', // แปลง 1/0 เป็น true/false
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    //User 1 คน มีข้อมูลส่วนตัว 1 ชุด
    public function information()
    {
        // เชื่อมไปที่ Model UserInformation ใช้ 'username' เป็นตัวเชื่อม
        return $this->hasOne(UserInformation::class, 'username', 'username');
    }
}