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
        'title_id', 
        'firstname',
        'lastname',
        'firstname_en',
        'lastname_en',
        'phone_number',
        'institute',
        'contact_address',
        'username',
        'faculty_id',
        'department_id',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id', 'faculty_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }
    
    public function title()
    {
        return $this->belongsTo(Title::class, 'title_id', 'title_id');
    }
}