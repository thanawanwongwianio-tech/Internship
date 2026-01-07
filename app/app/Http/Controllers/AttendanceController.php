<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\SessionCheckPoint;
use App\Models\CourseAttendance;
use Illuminate\Support\Facades\DB;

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
                $query->whereIn('registration_status', ['สำเร็จ', 'approved']) // เพิ่ม 1 สำหรับกรณีที่ใช้ boolean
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
}