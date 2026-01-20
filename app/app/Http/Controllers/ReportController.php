<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\User;

class ReportController extends Controller
{   
    public function index() {
        return view('pages.Report.index');
    }

    public function show(Request $request) {
        $courseSession = CourseSession::with(['course', 'locations'])
            ->withCount([
                // 1. นับคนที่ลงทะเบียนสำเร็จ (registration_status = 1)
                'enrollments as approved_enrollments_count' => function ($q) {
                    $q->where('registration_status', 1);
                },
                
                // 2. นับคนที่ยกเลิก (registration_status = 3)
                'enrollments as cancelled_enrollments_count' => function ($q) {
                    $q->where('registration_status', 3);
                },

                // 3. นับคนที่ผ่านการอบรม (completion_status = 1)
                'enrollments as passed_enrollments_count' => function ($q) {
                    $q->where('completion_status', 1);
                    // ถ้าต้องการมั่นใจว่าต้องเป็นคนที่ลงทะเบียนสำเร็จด้วย ให้เพิ่มบรรทัดนี้:
                    // $q->where('registration_status', 1); 
                }
            ])
            ->where('course_session_id', $request->id) // หรือ $id ตามที่คุณรับมา
            ->firstOrFail();

        // 2. Query ดึงสถิติรายคณะ (เฉพาะคนที่ลงทะเบียนสำเร็จ)
        // เชื่อมจาก Enrollment -> User -> UserInformation -> Faculty
        $facultyStats = \App\Models\Enrollment::join('User', 'Enrollment.username', '=', 'User.username')
            ->join('UserInformation', 'User.username', '=', 'UserInformation.username')
            ->join('Faculty', 'UserInformation.faculty_id', '=', 'Faculty.faculty_id')
            ->where('Enrollment.course_session_id', $courseSession->course_session_id)
            ->where('Enrollment.registration_status', 1)
            ->select('Faculty.faculty_name', DB::raw('count(*) as total'))
            ->groupBy('Faculty.faculty_name')
            ->get();

        $enrollments = Enrollment::where('course_session_id', $courseSession->id)->get();

        $users = User::whereIn('id', $enrollments->pluck('user_id'))->get();

        return view('pages.Report.show', compact('courseSession', 'enrollments', 'users', 'facultyStats'));
    }

    public function dashboard() {
        return view('pages.Report.dashboard');
    }
}