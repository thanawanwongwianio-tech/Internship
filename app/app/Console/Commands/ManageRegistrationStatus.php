<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CourseSession;
use Carbon\Carbon;

class ManageRegistrationStatus extends Command
{
    // ชื่อคำสั่งสำหรับเรียกใช้ผ่าน artisan
    protected $signature = 'registration:manage-status';

    // คำอธิบายคำสั่ง
    protected $description = 'เปิดหรือปิดการลงทะเบียนอัตโนมัติตามวันเวลาที่กำหนด';

    public function handle()
    {
        $now = Carbon::now();

        // --- CASE 1: เปิดการลงทะเบียนอัตโนมัติ ---
        // ค้นหา Session ที่ปิดอยู่ (close) แต่ "ถึงเวลาเริ่มแล้ว" และ "ยังไม่หมดเวลา"
        $toOpen = CourseSession::where('session_status', 'close')
            ->where('registration_start_datetime', '<=', $now)
            ->where('registration_end_datetime', '>', $now)
            ->get();

        foreach ($toOpen as $session) {
            $session->update(['session_status' => 'open']);
            $this->info("เปิดการลงทะเบียน");
        }

        // --- CASE 2: ปิดการลงทะเบียนอัตโนมัติ ---
        // ค้นหา Session ที่เปิดอยู่ (open) แต่ "เลยเวลาปิดแล้ว"
        $toClose = CourseSession::where('session_status', 'open')
            ->where('registration_end_datetime', '<', $now)
            ->get();

        foreach ($toClose as $session) {
            $session->update(['session_status' => 'close']);
            $this->info("ปิดการลงทะเบียน");
        }
    }
}