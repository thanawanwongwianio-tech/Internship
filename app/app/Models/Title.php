<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Title extends Model
{
    use HasFactory;

    protected $table = 'Title';
    protected $primaryKey = 'title_id';
    public $timestamps = false;

    protected $fillable = [
        'title_name',
        'title_en',
    ];
}