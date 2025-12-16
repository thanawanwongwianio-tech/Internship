<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'Faculty';
    protected $primaryKey = 'faculty_id';
    public $timestamps = false; // ตารางนี้ไม่มี updated_at
    const CREATED_AT = 'created_at';

    protected $fillable = ['faculty_name'];
}