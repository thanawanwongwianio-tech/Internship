<?php
namespace App\Http\Controllers;

use App\Models\CourseSession;
use Illuminate\Http\Request;
use App\Models\Enrollment;


class TrainingController extends Controller
{
    public function index()
    {
        $sessions = CourseSession::with([
            'course',
            'locations'
        ])->withCount('enrollments')->get();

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
        $username = 'guest';

        $exists = Enrollment::where('course_session_id', $courseSession->course_session_id)
            ->where('username', $username)
            ->exists();

        if ($exists) {
            return redirect()->route('statusenrollment')
                ->with('error', 'คุณได้ลงทะเบียนแล้ว');
        }

        Enrollment::create([
            'course_session_id'   => $courseSession->course_session_id,
            'username'            => 'somying',
            'registration_date'   => now(),
            'registration_status' => 'รอยืนยัน',
            'completion_status'   => 0,
            'evaluation_status'   => 0,
            'final_score'         => null,
        ]);

        return redirect()->route('statusenrollment')
            ->with('success', 'ลงทะเบียนเรียบร้อย');
    }
    
}


