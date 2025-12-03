<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'Course';
    protected $primaryKey = 'course_id';
    public $timestamps = false;

    protected $fillable = [
        'course_id',
        'course_name_th',
        'course_name_en',
        'description',
        'status',
        'created_at',
        'deleted_at',
    ];
}
