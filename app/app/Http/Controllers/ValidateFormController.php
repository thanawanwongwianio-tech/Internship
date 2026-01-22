<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;

class ValidateFormController extends Controller
{
    // App/Http/Controllers/API/VerificationController.php (TMS)

    //check is_Enrollment and is_course
    public function checkAccess(Request $request)
    {
        // 1. รับค่า (ใช้ชื่อ key ปกติ)
        $enrollmentId = $request->input('enrollment_id');
        $course_session_uuid  = $request->input('course_session_uuid'); // รับค่าจาก key course_id

        if (!$enrollmentId || !$course_session_uuid) {
            return response()->json(['status' => 'error', 'message' => 'Missing parameters: enrollment_id or course_session_uuid'], 400);
        }

        // 2. Query Database
        // $data = DB::table('Enrollment')
        //     ->join('CourseSession', 'Enrollment.course_session_id', '=', 'CourseSession.course_session_id')
        //     ->where('Enrollment.enrollment_id', $enrollmentId)
        //     ->where('CourseSession.uuid', $course_session_uuid)
        //     ->where('Enrollment.registration_status', 1)
        //     ->select(
        //         'Enrollment.enrollment_id',
        //         'Enrollment.username',
        //         'Enrollment.registration_status',
        //         'CourseSession.course_session_id',
        //         'CourseSession.uuid as course_session_uuid', // ตั้งชื่อใหม่ให้ชัดเจน
        //         'CourseSession.Course_id'
        //     )
        //     ->first();
        $data = Enrollment::where('enrollment_id', $enrollmentId)
            ->where('registration_status', 1) // สำเร็จ
            ->whereHas('courseSession', function ($q) use ($course_session_uuid) {
                $q->where('uuid', $course_session_uuid);
            })
            ->with('courseSession')
            ->first();

        // 3. ส่งค่ากลับ
        if (!$data) {
            return response()->json([
                'status'  => 'invalid',
                'enrollment_id' => $enrollmentId,
                'uuid' => $course_session_uuid,
                'message' => 'Enrollment not found or mismatch or something.'
            ], 404);
        }

        return response()->json([
            'status'       => 'valid',
            'course_session_uuid'  => $data->courseSession->uuid,
            'enrollment_id' => $data->enrollment_id,
            'username'     => $data->username,
            'data' => $data
        ], 200);
    }

    public function sendSigned(Request $request)
    {
        // 1. รับค่า (ใช้ชื่อ key ปกติ)
        $enrollmentId = $request->input('enrollment_id');
        $course_session_uuid  = $request->input('course_session_uuid'); // รับค่าจาก key course_id
        // $enrollmentId = '131';
        // $course_session_uuid  = '23';
        $secret = env('CROSS_SYSTEM_SECRET'); // รหัสลับ

        // 1. รวมข้อมูลเป็นก้อนเดียวกัน
        $dataString = "{$enrollmentId}|{$course_session_uuid}";

        // 2. สร้างลายเซ็น (Signature)
        $signature = hash_hmac('sha256', $dataString, $secret);

        // 3. สร้าง URL
        $url = config('services.ams.url') . "/checkSigned/?data=" . urlencode($dataString) . "&sig=$signature";


        // ส่ง User ไปตามลิงก์นี้...
        return redirect($url);
    }

    public function checkStatus(Request $request)
    {
        try {
            $enrollmentId = $request->input('enrollment_id');

            $expected = hash_hmac(
                'sha256',
                $enrollmentId,
                env('CROSS_SYSTEM_SECRET')
            );

            if (!hash_equals($expected, $request->header('X-SERVICE-SIGNATURE'))) {
                return response()->json([
                    'success' => false,
                    'msg' => 'invalid_signature'
                ], 403);
            }

            $enroll = Enrollment::with('user.information')->find($enrollmentId);
            //ไม่เจอ
            if (!$enroll) {
                return response()->json([
                    'success' => false,
                    'msg' => 'not_found'
                ], 200);
            }
            //  ไม่ผ่านการอนุมัติ
            if ($enroll->registration_status !== 1) {
                return response()->json([
                    'success' => false,
                    'msg' => 'not_approved'
                ], 200);
            }
            // ไม่ผ่านการอบรม
            if ($enroll->completion_status !== 1) {
                return response()->json([
                    'success' => false,
                    'msg' => 'failed_the_training'
                ], 200);
            }

            // ผ่าน
            return response()->json([
                'success'   => true,
                'evaluated' => $enroll->evaluation_status === 1,
                'user'     => $enroll->user,
                'enrollId' => $enroll->enrollment_id,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['msg' =>  $e->getMessage()], 403);;
        }
    }

    public function updateEvaluationStatus(Request $request)
    {
        try {
            $enrollmentId = $request->input('enrollmentId') ?? $request->query('enrollmentId');

            $expected = hash_hmac(
                'sha256',
                $enrollmentId,
                env('CROSS_SYSTEM_SECRET')
            );

            if (!hash_equals($expected, $request->header('X-SERVICE-SIGNATURE'))) {
                abort(403, 'Invalid service signature');
            }


            $enroll = Enrollment::findOrFail($enrollmentId);


            if ($enroll->registration_status !== 1) {
                return response()->json(['error' => true, 'message' => 'Enrollment not approved'], 200);
            }
            if ($enroll->completion_status !== 1) {
                return response()->json(['error' => true, 'message' => 'failed_the_training'], 200);
            }
            if ($enroll->evaluation_status == 1) {
                return response()->json(['error' => true, 'message' => 'Evaluated'], 200);
            }

            if ($enroll->evaluation_status !== 1) {
                $enroll->evaluation_status = 1;
                $enroll->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'evaluated'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);;
        }
    }
}
