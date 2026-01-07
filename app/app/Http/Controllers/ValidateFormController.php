<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\SessionCheckPoint;
use App\Models\CourseAttendance;
use Illuminate\Support\Facades\DB;

class ValidateFormController extends Controller
{
// App/Http/Controllers/API/VerificationController.php (TMS)

public function checkAccess(Request $request)
{
    // 1. รับค่า (ใช้ชื่อ key ปกติ)
    $enrollmentId = $request->input('enrollment_id');
    $course_uuid  = $request->input('course_uuid'); // รับค่าจาก key course_id

    if (!$enrollmentId || !$course_uuid) {
        return response()->json(['status' => 'error', 'message' => 'Missing parameters: enrollment_id or course_uuid'], 400);
    }

    // 2. Query Database
    $data = DB::table('Enrollment')
        ->join('CourseSession', 'Enrollment.course_session_id', '=', 'CourseSession.course_session_id')
        ->where('Enrollment.enrollment_id', $enrollmentId)
        ->where('CourseSession.uuid', $course_uuid)
        ->where('Enrollment.registration_status', 'สำเร็จ')
        ->select(
            'Enrollment.enrollment_id',
            'Enrollment.username',
            'Enrollment.registration_status',
            'CourseSession.course_session_id',
            'CourseSession.uuid as course_uuid', // ตั้งชื่อใหม่ให้ชัดเจน
            'CourseSession.Course_id'
        )
        ->first();

    // 3. ส่งค่ากลับ (ห้ามใช้ dd)
    if ($data) {
        return response()->json([
            'status'    => 'valid',
            'course_uuid' => $data->course_uuid, // ส่ง uuid กลับไปให้ AMS เช็ค
            'data'      => $data
        ], 200);
    } else {
        return response()->json([
            'status'  => 'invalid',
            'message' => 'Enrollment not found or mismatch'
        ], 404);
    }
}

public function testSigned(Request $request)
{
    // 1. รับค่า (ใช้ชื่อ key ปกติ)
    // $enrollmentId = $request->input('enrollment_id');
    // $course_uuid  = $request->input('course_uuid'); // รับค่าจาก key course_id

    $enrollmentId = 103;
    $course_uuid  = 23;
$secret = env('CROSS_SYSTEM_SECRET'); // รหัสลับ

// 1. รวมข้อมูลเป็นก้อนเดียวกัน
$dataString = "{$enrollmentId}|{$course_uuid}"; 

// 2. สร้างลายเซ็น (Signature)
$signature = hash_hmac('sha256', $dataString, $secret);

// 3. สร้าง URL
$url = "http://dekjummum.buu.in.th:8320/checkSigned?data=" . urlencode($dataString) . "&sig=$signature";

// ส่ง User ไปตามลิงก์นี้...
return redirect($url);
}
}