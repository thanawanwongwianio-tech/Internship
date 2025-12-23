<?php
namespace App\Http\Controllers;

use App\Models\CourseSession;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    public function index()
    {
           $sessions = CourseSession::with(['course', 'locations'])
    ->withCount([
        'enrollments as approved_enrollments_count' => function ($q) {
            $q->where('registration_status', 'สำเร็จ');
        }
    ])
    ->get();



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
    $username = Auth::user()->username;

    // ❌ ห้ามลงทะเบียนซ้ำ (ยกเว้นเคยยกเลิก)
    $exists = Enrollment::where('course_session_id', $courseSession->course_session_id)
        ->where('username', $username)
        ->where('registration_status', '!=', 'ยกเลิก')
        ->exists();

    if ($exists) {
        return redirect()->route('statusenrollment')
            ->with('error', 'คุณได้ลงทะเบียนรอบนี้แล้ว');
    }

// เช็คที่นั่ง (นับเฉพาะ สำเร็จ)
$approvedCount = Enrollment::where('course_session_id', $courseSession->course_session_id)
    ->where('registration_status', 'สำเร็จ')
    ->count();

if ($approvedCount >= $courseSession->seats_total) {
    return back()->with('error', 'ที่นั่งเต็มแล้ว');
}

Enrollment::create([
    'course_session_id'   => $courseSession->course_session_id,
    'username'            => $username,
    'registration_date'   => now(),
    'registration_status' => 'รอยืนยัน', // ✅ ยังไม่หักที่นั่ง
    'completion_status'   => 0,
    'evaluation_status'   => 0,
    'final_score'         => null,
]);


    return redirect()->route('statusenrollment')
        ->with('success', 'ลงทะเบียนเรียบร้อย (รอการยืนยัน)');
}
}


