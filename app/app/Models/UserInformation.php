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

    // ปิด Timestamp เพราะไม่มี created_at/updated_at 
    public $timestamps = false;

    protected $fillable = [
        'title',            
        'firstname',        
        'lastname',       
        'phone_number',     
        'institute',        
        'contact_address',  
        'username',         // FK  User
        'faculty_id',       // FK คณะ (สำหรับภายนใน)
        'department_id',    // FK สาขา/หน่วยงาน (สำหรับภายใน)
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }
}