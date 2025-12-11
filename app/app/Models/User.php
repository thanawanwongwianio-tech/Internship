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

    protected $fillable = [
        'username',     
        'email',        
        'password',     
        'is_internal',  // 1=ใน, 0=นอก
        'role_id',     
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed', // เข้ารหัส Password ให้อัตโนมัติเมื่อ Save
        'is_internal' => 'boolean', // แปลง 1/0 เป็น true/false
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    public function information()
    {
        return $this->hasOne(UserInformation::class, 'username', 'username');
    }
}