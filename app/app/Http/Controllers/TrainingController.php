<?php
namespace App\Http\Controllers;

use App\Models\CourseSession;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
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

        $approvedCount = Enrollment::where('course_session_id', $courseSession->course_session_id)
            ->where('registration_status', 1)
            ->count();

        $availableSeats = $courseSession->seats_total - $approvedCount;

        return view('pages.Homepage.detail', compact('courseSession', 'availableSeats'));
    }

 public function register(Request $request, CourseSession $courseSession)
    {

        $user = Auth::user();
        $username = $user->username;

        $now = now();

        // ❌ ยังไม่เปิดรับสมัคร
        if (
            $courseSession->registration_start_datetime &&
            $now->lt($courseSession->registration_start_datetime)
        ) {
            return back()->with('error', 'ยังไม่ถึงวันเปิดรับสมัคร');
        }

        // ❌ ปิดรับสมัครแล้ว
        if (
            $courseSession->registration_end_datetime &&
            $now->gt($courseSession->registration_end_datetime)
        ) {
            return back()->with('error', 'ปิดรับสมัครแล้ว');
        }

        // ❌ ห้ามลงทะเบียนซ้ำ
        $exists = Enrollment::where('course_session_id', $courseSession->course_session_id)
            ->where('username', $username)
            ->where('registration_status', '!=', 3)
            ->exists();

        if ($exists) {
            return redirect()->route('statusenrollment')
                ->with('error', 'คุณได้ลงทะเบียนรอบนี้แล้ว');
        }

        DB::beginTransaction();

        try {

            // เช็คจำนวนที่นั่ง (Lock ป้องกันจองพร้อมกัน)
            $approvedCount = Enrollment::where('course_session_id', $courseSession->course_session_id)
                ->where('registration_status', 1)
                ->lockForUpdate()
                ->count();

            if ($approvedCount >= $courseSession->seats_total) {
                DB::rollBack();
                return back()->with('error', 'ที่นั่งเต็มแล้ว');
            }

            // กำหนดสถานะ
            $registrationStatus = $courseSession->auto_approve_registration == 1 ? 1 : 2;

            Enrollment::create([
                'course_session_id'   => $courseSession->course_session_id,
                'username'            => $username,
                'registration_date'   => now(),
                'registration_status' => $registrationStatus,
                'completion_status'   => 0,
                'evaluation_status'   => 0,
                'final_score'         => null,
            ]);

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาด');
        }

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
