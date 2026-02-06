<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\SessionCheckPoint;
use App\Models\CourseAttendance;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display the attendance sheet for a specific course session.
     */
    public function showAttendanceSheet($courseSessionId)
    {
        // 1. ดึงข้อมูลรอบการอบรมพร้อมกรอง enrollments เฉพาะที่มีสถานะสำเร็จ หรือ approved
        $session = CourseSession::with([
            'enrollments' => function($query) {
                $query->whereIn('registration_status', [1, 'approved']) // เพิ่ม 1 สำหรับกรณีที่ใช้ boolean
                    ->with(['user.information', 'attendances']); // ดึงข้อมูลชื่อและประวัติเช็คชื่อมาพร้อมกัน
            },
            'checkPoints' => function($query) {
                $query->orderBy('sequence_number', 'asc'); // เรียงลำดับครั้งที่เช็คชื่อ
            }
        ])->findOrFail($courseSessionId);

        // 2. ดึงข้อมูล check points (สามารถเรียกผ่าน $session->checkPoints ได้เลยใน view)
        $checkPoints = $session->checkPoints;

        // 3. ส่งข้อมูลไปยัง view
        return view('pages.CourseSession.attendance-check', compact('session', 'checkPoints'));
    }

    public function markAttendance(Request $request)
    {
        try {
            $now = now(); // เก็บเวลาไว้ใช้ทั้งตอนบันทึกและตอนตอบกลับ
            DB::table('CourseAttendance')->updateOrInsert(
                [
                    'enrollment_id' => $request->enrollment_id,
                    'check_point_id' => $request->check_point_id,
                ],
                [
                    'timestamp' => $now,
                    'check_status' => 'present',
                ]
            );

            // นับจำนวนครั้งที่เช็คชื่อล่าสุดของคนนี้
            $currentCount = CourseAttendance::where('enrollment_id', $request->enrollment_id)->count();

            return response()->json([
                'success' => true,
                'attendance' => [
                    'timestamp' => $now->format('H:i:s'),
                    'check_status' => 'present'
                ],
                'current_count' => $currentCount // ส่งจำนวนครั้งที่เช็คแล้วกลับไป
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล'], 500);
        }
    }

    public function generateQrCode(Request $request)
    {
        $request->validate([
            'check_point_id' => 'required|exists:SessionCheckPoint,check_point_id',
            'minutes' => 'required|integer|min:1'
        ]);

        $checkPoint = SessionCheckPoint::find($request->check_point_id);

        // 1. สร้าง Secret Key และกำหนดเวลา
        $secretKey = Str::uuid();
        $startTime = Carbon::now();
        $endTime = $startTime->copy()->addMinutes($request->minutes);

        // 2. อัปเดตลง Database
        $checkPoint->update([
            'qr_secret_key' => $secretKey,
            'qr_duration_minutes' => $request->minutes,
            'qr_start_datetime' => $startTime,
            'qr_end_datetime' => $endTime,
        ]);

        // 3. สร้าง URL สำหรับสแกน
        $targetUrl = route('attendance.check-in', ['secret' => $secretKey]);

        // 4. สร้างรูป QR Code (ส่งกลับเป็น SVG string)
        $qrImage = QrCode::size(250)->generate($targetUrl);

        return response()->json([
            'success' => true,
            'qr_image' => (string) $qrImage, // แปลงเป็น string เพื่อส่งผ่าน JSON
            'check_point_name' => "จุดเช็คชื่อที่ " . $checkPoint->sequence_number, // หรือชื่ออื่นๆ ตามต้องการ
            'expires_at' => $endTime->toIso8601String()
        ]);
    }

    public function stopQrCode(Request $request)
    {
        $request->validate([
            'check_point_id' => 'required|exists:SessionCheckPoint,check_point_id',
        ]);

        $checkPoint = SessionCheckPoint::find($request->check_point_id);
        
        // เคลียร์ค่าเพื่อปิดใช้งาน QR ทันที
        $checkPoint->update([
            'qr_end_datetime' => Carbon::now(), // หมดเวลาทันที
        ]);

        return response()->json(['success' => true]);
    }

    public function getActiveQrCode($checkPointId)
    {
        $checkPoint = SessionCheckPoint::find($checkPointId);

        if (!$checkPoint) {
            return response()->json(['active' => false]);
        }

        $now = Carbon::now();

        // เช็คว่ามี Key และยังไม่หมดเวลา (End time > Now)
        if ($checkPoint->qr_secret_key && $checkPoint->qr_end_datetime && $checkPoint->qr_end_datetime->gt($now)) {
            
            // 1. Re-Generate QR จาก Key เดิม (รูปเดิมเป๊ะ)
            $targetUrl = route('attendance.check-in', ['secret' => $checkPoint->qr_secret_key]);
            $qrImage = QrCode::size(250)->generate($targetUrl);

            // 2. คำนวณเวลาที่เหลือ (นาที) เพื่อเอาไปโชว์ใน Input (เผื่อ user อยากรู้)
            // แต่ตัวนับถอยหลังจะใช้ expires_at เป็นหลัก
            $minutesLeft = $now->diffInMinutes($checkPoint->qr_end_datetime);

            return response()->json([
                'active' => true,
                'qr_image' => (string) $qrImage,
                'check_point_name' => "จุดเช็คชื่อที่ " . $checkPoint->sequence_number,
                'expires_at' => $checkPoint->qr_end_datetime->toIso8601String(), // ส่งเวลาจบไปให้ JS คำนวณเอง
                'minutes_setting' => $checkPoint->qr_duration_minutes // ส่งค่าเดิมที่เคยตั้งไว้
            ]);
        }

        return response()->json(['active' => false]);
    }
}