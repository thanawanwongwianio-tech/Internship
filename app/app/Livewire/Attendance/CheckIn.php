<?php

namespace App\Livewire\Attendance;

use Livewire\Component;
use App\Models\SessionCheckPoint;
use App\Models\Enrollment;
use App\Models\CourseAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CheckIn extends Component
{
    public $secret;
    public $checkPoint;
    public $enrollment;
    
    // State สำหรับ UI
    public $status = 'loading'; // loading, ready, success, error_expired, error_not_enrolled, error_invalid
    public $message = '';

    public function mount($secret)
    {
        $this->secret = $secret;
        $this->validateCheckIn();
    }

    public function validateCheckIn()
    {
        // 1. หา CheckPoint จาก Secret Key
        $this->checkPoint = SessionCheckPoint::with('courseSession.course')
            ->where('qr_secret_key', $this->secret)
            ->first();

        // กรณีไม่พบ QR หรือ Key ผิด
        if (!$this->checkPoint) {
            $this->status = 'error_invalid';
            $this->message = 'QR Code ไม่ถูกต้อง หรือถูกยกเลิกไปแล้ว';
            return;
        }

        // 2. เช็คเวลาหมดอายุ (Expired Check)
        if (Carbon::now() >= $this->checkPoint->qr_end_datetime) {
            $this->status = 'error_expired';
            $this->message = 'QR Code นี้หมดเวลาการใช้งานแล้ว';
            return;
        }

        // 3. เช็คสิทธิ์การเข้าอบรม (Enrollment Check)
        // หา enrollment ของ user ปัจจุบัน ใน session นี้
        $user = Auth::user();
        $this->enrollment = Enrollment::where('course_session_id', $this->checkPoint->course_session_id)
            ->where('username', $user->username) // หรือ user_id ตาม FK ของคุณ
            ->where('registration_status', 1) // ต้องได้รับการอนุมัติแล้ว
            ->first();

        if (!$this->enrollment) {
            $this->status = 'error_not_enrolled';
            $this->message = 'คุณไม่ได้ลงทะเบียนในรอบการอบรมนี้';
            return;
        }

        // ตรวจสอบว่าเช็คชื่อไปแล้วหรือยัง? (ถ้าเช็คแล้วอาจจะบอกว่าเช็คแล้ว หรือให้เช็คซ้ำได้แล้วแต่ Logic)
        $existingAttendance = CourseAttendance::where('enrollment_id', $this->enrollment->enrollment_id)
            ->where('check_point_id', $this->checkPoint->check_point_id)
            ->exists();

        if ($existingAttendance) {
            $this->status = 'success'; // ให้ถือว่าสำเร็จเลย (หรือจะขึ้นเตือนว่าเช็คไปแล้วก็ได้)
            $this->message = 'คุณได้ทำการเช็คชื่อในรอบนี้ไปแล้ว';
            return;
        }

        // ผ่านทุกเงื่อนไข พร้อมเช็คชื่อ
        $this->status = 'ready';
    }

    public function confirmCheckIn()
    {
        // Double check อีกรอบก่อนบันทึก
        if ($this->status !== 'ready') return;
        if (Carbon::now()->gt($this->checkPoint->qr_end_datetime)) {
            $this->status = 'error_expired';
            $this->message = 'QR Code หมดเวลาพอดี กรุณาติดต่อเจ้าหน้าที่';
            return;
        }

        // บันทึกการเช็คชื่อ
        CourseAttendance::create([
            'enrollment_id' => $this->enrollment->enrollment_id,
            'check_point_id' => $this->checkPoint->check_point_id,
            'timestamp' => Carbon::now(),
            'check_status' => 'present', // หรือสถานะอื่นๆ
        ]);

        $this->status = 'success';
        $this->message = 'เช็คชื่อเรียบร้อยแล้ว!';
    }

    public function render()
    {
        return view('livewire.Attendance.check-in')->layout('layouts.blank'); // ใช้ Layout เปล่าๆ ไม่มีเมนูให้กวนใจ
    }
}