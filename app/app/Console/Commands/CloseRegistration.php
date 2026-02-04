<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CourseSession;
use Carbon\Carbon;

class CloseRegistration extends Command
{
    // ชื่อคำสั่งสำหรับเรียกใช้ผ่าน artisan
    protected $signature = 'registration:close-expired';

    // คำอธิบายคำสั่ง
    protected $description = 'ปิดสถานะการลงทะเบียนอัตโนมัติเมื่อเลยกำหนดวันปิดรับ';

    public function handle()
    {
        $now = Carbon::now();

        // ค้นหา Session ที่ยังเปิดอยู่ (session_status = 'open') 
        // แต่เลยกำหนดวันปิดรับ (registration_end_datetime < ตอนนี้)
        $expiredSessions = CourseSession::where('session_status', 'open')
            ->where('registration_end_datetime', '<', $now)
            ->get();

        $count = $expiredSessions->count();

        foreach ($expiredSessions as $session) {
            $session->update([
                'session_status' => 'close' // เปลี่ยนเป็นปิดการอบรม
            ]);
            
            $this->info("ปิดการลงทะเบียนสำหรับโครงการ: {$session->session_name}");
        }

        if ($count > 0) {
            $this->info("ดำเนินการเสร็จสิ้น ปิดไปทั้งหมด {$count} โครงการ");
        } else {
            $this->info("ไม่มีโครงการที่หมดอายุในขณะนี้");
        }
    }
}