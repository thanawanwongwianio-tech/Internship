<?php

use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\SessionCheckPoint;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// ... ในคลาส Livewire
public $selectedCheckPointId;
public $minutes = 15; // ค่า Default เวลาหมดอายุ
public $qrCodeUrl = null; // เก็บรูป QR เพื่อแสดงผล

public function generateQr()
{
    $checkPoint = SessionCheckPoint::find($this->selectedCheckPointId);
    
    // 1. สร้าง Secret Key ใหม่ (ใช้ UUID เพื่อความปลอดภัยและไม่ซ้ำ)
    $secretKey = Str::uuid();
    
    // 2. กำหนดเวลาเริ่ม-จบ
    $startTime = Carbon::now();
    $endTime = $startTime->copy()->addMinutes($this->minutes);

    // 3. บันทึกลงฐานข้อมูล
    $checkPoint->update([
        'qr_secret_key' => $secretKey,
        'qr_duration_minutes' => $this->minutes,
        'qr_start_datetime' => $startTime,
        'qr_end_datetime' => $endTime,
    ]);

    // 4. สร้าง URL สำหรับให้ User สแกน
    // ลิงก์จะวิ่งไปที่ Route เช็คชื่อโดยแนบ Key ไปด้วย
    $targetUrl = route('attendance.check-in', ['secret' => $secretKey]);

    // 5. Generate รูป QR Code (SVG)
    $this->qrCodeUrl = QrCode::size(300)->generate($targetUrl);
    
    // สั่งเปิด Modal แสดง QR Code (ถ้ามี)
    $this->dispatch('show-qr-modal'); 
}