<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $table = 'Certificate';
    protected $primaryKey = 'certificate_id'; 

    protected $fillable = [
        'cert_number',
        'fullname_on_cert',
        'issue_date',
        'language',
        'is_change_name',
        'enrollment_id',
        'created_at',
        'updated_at'
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id', 'enrollment_id');
    }
}