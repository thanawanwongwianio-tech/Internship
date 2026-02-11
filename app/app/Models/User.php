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

    /* public static function API_Oauth2 ($API_PATH,$Scope,$ProvisionKey) {
        // POST Request
        $curl = curl_init();
        $data = [
            "client_secret"=> "3A6ieF4AUwZLySVb9aoZvXgF57n1hBFs",
            "client_id"=> "cpf9mIFMWOBHB4NdUzLFhgcvHDhQoX0m",
            "grant_type"=> "password",
            "scope"=>$Scope,//Auth ตามเส้น API ที่เรียกใช้
            "provision_key"=>$ProvisionKey,// Auth ตามเส้น API ที่เรียกใช้
            "authenticated_userid"=>"library-training"
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://kong-dev.buu.ac.th/$API_PATH/oauth2/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);
        $data = json_decode($response, true);
        curl_close($curl);
        return $data;
    }

    public static function APILoginBuu ($API_PATH,$username,$password,$token) {
        // POST Request
        $curl = curl_init();
        $data = [
            "username"=>$username,
            "password"=>$password,
            "secret"=>false
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://kong-dev.buu.ac.th/$API_PATH",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer '.$token
            ]
        ]);

        $response = curl_exec($curl);
        $data = json_decode($response, true);
        curl_close($curl);
        return $data;
    } */

    public static function API_Oauth2($API_PATH, $Scope, $ProvisionKey)
    {
        // POST Request
        $curl = curl_init();
        $data = [
            "client_secret" => "3A6ieF4AUwZLySVb9aoZvXgF57n1hBFs",
            "client_id" => "cpf9mIFMWOBHB4NdUzLFhgcvHDhQoX0m",
            "grant_type" => "password",
            "scope" => $Scope, //Auth ตามเส้น API ที่เรียกใช้
            "provision_key" => $ProvisionKey, // Auth ตามเส้น API ที่เรียกใช้
            "authenticated_userid" => "library-training"
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://kong-dev.buu.ac.th/$API_PATH/oauth2/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);
        $data = json_decode($response, true);
        curl_close($curl);
        return $data;
    }

    public static function APILoginBuu($API_PATH, $username, $password, $token)
    {
        // POST Request
        $curl = curl_init();
        $data = [
            "username" => $username,
            "password" => $password,
            "secret" => false
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://kong-dev.buu.ac.th/$API_PATH",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer ' . $token
            ]
        ]);

        $response = curl_exec($curl);
        $data = json_decode($response, true);
        curl_close($curl);
        return $data;
    }
}
