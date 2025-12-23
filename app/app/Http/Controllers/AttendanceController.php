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
        // 1. ดึงข้อมูลรอบการอบรมพร้อมกับ enrollments และ check points
        $session = CourseSession::with(['enrollments.user', 'checkPoints'])
                    ->findOrFail($courseSessionId);

        // 2. ดึงข้อมูล check points ของรอบการอบรมนี้
        $checkPoints = $session->checkPoints;

        // 3. ส่งข้อมูลไปยัง view
        return view('pages.CourseSession.attendance-check', compact('session', 'checkPoints'));
    }

    public function markAttendance(Request $request)
    {
        DB::table('CourseAttendance')->updateOrInsert(
            [
                'enrollment_id' => $request->enrollment_id,
                'check_point_id' => $request->check_point_id,
            ],
            [
                'timestamp' => now(),
                'check_status' => 'present',
            ]
        );

        return response()->json([
            'success' => true,
            'attendance' => [
                'timestamp' => now()->format('H:i')
            ]
        ]);
    }
}