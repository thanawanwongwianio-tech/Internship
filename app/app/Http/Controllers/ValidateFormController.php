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

    //check is_Enrollment and is_course
    public function checkAccess(Request $request)
    {
        // 1. รับค่า (ใช้ชื่อ key ปกติ)
        $enrollmentId = $request->input('enrollment_id');
        $course_uuid  = $request->input('course_session_uuid'); // รับค่าจาก key course_id

        if (!$enrollmentId || !$course_uuid) {
            return response()->json(['status' => 'error', 'message' => 'Missing parameters: enrollment_id or course_uuid'], 400);
        }

        // 2. Query Database
        // $data = DB::table('Enrollment')
        //     ->join('CourseSession', 'Enrollment.course_session_id', '=', 'CourseSession.course_session_id')
        //     ->where('Enrollment.enrollment_id', $enrollmentId)
        //     ->where('CourseSession.uuid', $course_uuid)
        //     ->where('Enrollment.registration_status', 1)
        //     ->select(
        //         'Enrollment.enrollment_id',
        //         'Enrollment.username',
        //         'Enrollment.registration_status',
        //         'CourseSession.course_session_id',
        //         'CourseSession.uuid as course_uuid', // ตั้งชื่อใหม่ให้ชัดเจน
        //         'CourseSession.Course_id'
        //     )
        //     ->first();
        $data = Enrollment::where('enrollment_id', $enrollmentId)
            ->where('registration_status', 1) // สำเร็จ
            ->whereHas('courseSession', function ($q) use ($course_uuid) {
                $q->where('uuid', $course_uuid);
            })
            ->with('courseSession')
            ->first();

        // 3. ส่งค่ากลับ
        if (!$data) {
            return response()->json([
                'status'  => 'invalid',
                'message' => 'Enrollment not found or mismatch'
            ], 404);
        }

        return response()->json([
            'status'       => 'valid',
            'course_uuid'  => $data->courseSession->uuid,
            'enrollment_id' => $data->enrollment_id,
            'username'     => $data->username,
        ], 200);
    }

    public function testSigned(Request $request)
    {
        // 1. รับค่า (ใช้ชื่อ key ปกติ)
        // $enrollmentId = $request->input('enrollment_id');
        // $course_uuid  = $request->input('course_uuid'); // รับค่าจาก key course_id

        $enrollmentId = '103';
        $course_session_uuid  = '22';
        $secret = env('CROSS_SYSTEM_SECRET'); // รหัสลับ

        // 1. รวมข้อมูลเป็นก้อนเดียวกัน
        $dataString = "{$enrollmentId}|{$course_session_uuid}";

        // 2. สร้างลายเซ็น (Signature)
        $signature = hash_hmac('sha256', $dataString, $secret);

        // 3. สร้าง URL
        $url = "http://127.0.0.1:8000/checkSigned?data=" . urlencode($dataString) . "&sig=$signature";

        // ส่ง User ไปตามลิงก์นี้...
        return redirect($url);
    }

    public function updateStatusToCompleted()
    {
        try {
            $enroll = Enrollment::findOrFail();
        } catch (\Exception $e) {
            return;
        }
    }
}
