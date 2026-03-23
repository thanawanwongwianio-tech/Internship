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

        // --- CASE 3: ปิดการลงทะเบียนอัตโนมัติ (ที่นั่งเต็ม) ---
        // ค้นหา Session ที่เปิดอยู่ และตั้งค่า auto_close_if_full = 1
        $toCloseFull = CourseSession::where('session_status', 'open')
            ->where('auto_close_if_full', 1)
            ->withCount(['enrollments as approved_count' => function ($query) {
                // 🟢 นับเฉพาะคนที่ลงทะเบียน "สำเร็จ" เท่านั้น (คนรออนุมัติไม่นับ)
                $query->where('registration_status', '1');
            }])
            ->get();

        foreach ($toCloseFull as $session) {
            // เช็คว่าคนที่ลงทะเบียนสำเร็จ (approved_count) >= จำนวนที่นั่งทั้งหมด (seats_total) หรือไม่
            if ($session->approved_count >= $session->seats_total) {
                $session->update(['session_status' => 'close']);
                $this->info("🔒 ปิดการลงทะเบียน (ที่นั่งเต็มแล้ว): ID {$session->course_session_id}");
            }
        }
    }
}