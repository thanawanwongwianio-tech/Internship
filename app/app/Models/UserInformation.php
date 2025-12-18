<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInformation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'UserInformation';
    protected $primaryKey = 'user_information_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'firstname',
        'lastname',
        'phone_number',
        'institute',
        'contact_address',
        'username',
        'faculty_id',
        'department_id',
        'created_at'
    ];

    protected $casts = [
        'password' => 'hashed',
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function faculty()
    {
                                    //(Model, Foreign Key, Owner Key)
        return $this->belongsTo(Faculty::class, 'faculty_id', 'faculty_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }
}