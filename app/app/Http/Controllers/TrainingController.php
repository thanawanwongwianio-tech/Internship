<?php
namespace App\Http\Controllers;

use App\Models\CourseSession;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\EnrollmentStatusMail;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
       $startDate = $request->get('startDate');
$endDate   = $request->get('endDate');


        $sessions = CourseSession::with(['course', 'locations'])
            ->withCount([
                'enrollments as approved_enrollments_count' => function ($q) {
                    $q->where('registration_status', 1);
                }
            ])
            ->where('session_status', 'open')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('course', function ($qc) use ($search) {
                    $qc->where('course_name_th', 'like', "%{$search}%")
                    ->orWhere('course_name_en', 'like', "%{$search}%");
                });
            })


//                 ->when($startDate, fn ($q) =>
//     $q->whereDate('session_start_datetime', '>=', $startDate)
// )
// ->when($endDate, fn ($q) =>
//     $q->whereDate('session_end_datetime', '<=', $endDate) // ✅ ใช้วันจบคอร์ส
// )
->when($startDate || $endDate, function ($q) use ($startDate, $endDate) {
    $q->where(function ($qq) use ($startDate, $endDate) {

        // 📌 เลือกวันเดียว (Start อย่างเดียว)
        if ($startDate && !$endDate) {
            $qq->whereDate('session_end_datetime', '>=', $startDate);
        }

        // 📌 เลือกวันสิ้นสุดอย่างเดียว
        elseif (!$startDate && $endDate) {
            $qq->whereDate('session_start_datetime', '<=', $endDate);
        }

        // 📌 เลือกเป็นช่วง → เอาคอร์สที่ "ทับซ้อนช่วงนี้"
        elseif ($startDate && $endDate) {
            $qq->where(function ($q2) use ($startDate, $endDate) {
                $q2->whereBetween('session_start_datetime', [$startDate, $endDate])
                   ->orWhereBetween('session_end_datetime', [$startDate, $endDate])
                   ->orWhere(function ($q3) use ($startDate, $endDate) {
                       $q3->where('session_start_datetime', '<=', $startDate)
                          ->where('session_end_datetime', '>=', $endDate);
                   });
            });
        }

    });
})




                    ->orderByRaw('
        CASE
            WHEN approved_enrollments_count >= seats_total THEN 1
            ELSE 0
        END ASC
    ')
    ->withCount([
    'enrollments as approved_enrollments_count' => function ($q) {
        $q->where('registration_status', 1);
    }
])

->orderByRaw('
    CASE
        WHEN approved_enrollments_count >= seats_total THEN 1
        ELSE 0
    END ASC
')
        ->orderByRaw('(seats_total - approved_enrollments_count) ASC')
        ->orderBy('session_start_datetime', 'asc')
        ->paginate(9)
        ->withQueryString();

        return view('pages.Homepage.home', compact('sessions'));
    }

    public function detail(CourseSession $courseSession)
    {
        $courseSession->load([
            'course',
            'locations',
            'enrollments'
        ]);

        return view('pages.Homepage.detail', compact('courseSession'));
    }

    public function register(Request $request, CourseSession $courseSession)
    {
        $user = Auth::user();
        $username = $user->username;
    //26 กุมภาพันธ์ 2567 เพิ่มเช็ควันเปิด-ปิดรับสมัคร
    $now = now();

    // ❌ ยังไม่ถึงวันเปิดรับ
    if (
        $courseSession->registration_start_datetime &&
        $now->lt($courseSession->registration_start_datetime)
    ) {
        return back()->with('error', 'ยังไม่ถึงวันเปิดรับสมัคร');
    }

    // ❌ เลยวันปิดรับสมัคร
    if (
        $courseSession->registration_end_datetime &&
        $now->gt($courseSession->registration_end_datetime)
    ) {
        return back()->with('error', 'ปิดรับสมัครแล้ว');
    }
    //เพิ่มมาวันที่ทำ 26 กุมภาพันธ์ 2567
        // ❌ ห้ามลงทะเบียนซ้ำ (ยกเว้นเคยยกเลิก)
        $exists = Enrollment::where('course_session_id', $courseSession->course_session_id)
            ->where('username', $username)
            ->where('registration_status', '!=', 3)
            ->exists();

        if ($exists) {
            return redirect()->route('statusenrollment')
                ->with('error', 'คุณได้ลงทะเบียนรอบนี้แล้ว');
        }

        // เช็คที่นั่ง (นับเฉพาะ สำเร็จ)
        $approvedCount = Enrollment::where('course_session_id', $courseSession->course_session_id)
            ->where('registration_status', 1)
            ->count();

        if ($approvedCount >= $courseSession->seats_total) {
            return back()->with('error', 'ที่นั่งเต็มแล้ว');
        }

        // กำหนดสถานะการลงทะเบียนตามการตั้งค่า auto_approve_registration
        $registrationStatus = 2; // ค่าเริ่มต้น
        if($courseSession->auto_approve_registration == 1){
            $registrationStatus = 1;
        }

        Enrollment::create([
            'course_session_id'   => $courseSession->course_session_id,
            'username'            => $username,
            'registration_date'   => now(),
            'registration_status' => $registrationStatus, // ✅ ยังไม่หักที่นั่ง
            'completion_status'   => 0,
            'evaluation_status'   => 0,
            'final_score'         => null,
        ]);

        // 🟢 เตรียมข้อมูลส่งเข้าอีเมล
        $user = $user;
        $courseName = $courseSession->course->course_name_th ?? $courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
        $note = null; // ข้อความ note ที่ใส่ตอนยกเลิก (ถ้ามี)

        // 🟢 สั่งส่งอีเมล! (ไม่ต้องกลัวเว็บค้าง เพราะเราใส่ ShouldQueue ไว้แล้ว ระบบจะเอาไปหย่อนลงตู้ไปรษณีย์ให้ทันที)
        Mail::to($user->email)->send(new EnrollmentStatusMail($user, $courseName, $registrationStatus == 1 ? 'approved' : 'registered', $note));

        return redirect()->route('statusenrollment')
            ->with('success', 'ลงทะเบียนเรียบร้อย (รอการยืนยัน)');
    }
}
