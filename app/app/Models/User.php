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
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'username',
        'email',
        'password',
        'status',
        'role_id',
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

}
