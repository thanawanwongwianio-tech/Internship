<?php

namespace App\Models;

// นำเข้า Class พื้นฐานที่จำเป็น
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // ใช้ Class นี้เพื่อให้ Login เข้าระบบได้
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes; // ใช้สำหรับการลบแบบกู้คืนได้ (Soft Delete)

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'User';
    protected $primaryKey = 'username'; 
    public $incrementing = false;       // สำคัญ: username เป็น string ไม่ใช่ id ตัวเลข
    protected $keyType = 'string';
    public $timestamps = false;         

    protected $fillable = [
        'username',
        'email',
        'password',
        'status',
        'is_google',
        'role_id',
        'created_at' 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function information()
    {
        return $this->hasOne(UserInformation::class, 'username', 'username');
    }

    public function enrollments()
{
    return $this->hasMany(
        Enrollment::class,
        'username',
        'username'
    );
}

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
}
