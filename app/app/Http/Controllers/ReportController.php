<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CourseSession;
use App\Models\Course;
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
        $facultyStats = Enrollment::join('User', 'Enrollment.username', '=', 'User.username')
            ->join('UserInformation', 'User.username', '=', 'UserInformation.username')
            ->join('Faculty', 'UserInformation.faculty_id', '=', 'Faculty.faculty_id')
            ->where('Enrollment.course_session_id', $request->id)
            ->where('Enrollment.registration_status', 1)
            ->select('Faculty.faculty_name', DB::raw('count(*) as total'))
            ->groupBy('Faculty.faculty_name')
            ->get();

        $enrollments = Enrollment::where('course_session_id', $request->id)->get();

        // เพิ่ม: สถิติการลงทะเบียนรายวัน
        $dailyEnrollments = Enrollment::where('course_session_id', $request->id)
            ->where('registration_status', '!=', 3) // ไม่นับคนที่ยกเลิก
            ->select(DB::raw('DATE(registration_date) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    // แปลงวันที่เป็น "9 ม.ค. 69" (ภาษาไทย)
                    'label' => \Carbon\Carbon::parse($item->date)->locale('th')->translatedFormat('j M y'),
                    'total' => $item->total
                ];
            });

        return view('pages.Report.show', compact('courseSession', 'enrollments', 'facultyStats', 'dailyEnrollments'));
    }

    public function monthlyReport(Request $request) {
        // กำหนดปีและเดือนปัจจุบันเป็นค่าเริ่มต้น
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));

        // 1. ดึงสถิติภาพรวม
        $sessionsQuery = CourseSession::whereYear('session_start_datetime', $year)
            ->whereMonth('session_start_datetime', $month)
            ->whereNull('deleted_at');

        $totalSessions = (clone $sessionsQuery)->count();
        $activeSessions = (clone $sessionsQuery)->where('session_status', 'open')->count();
        
        $totalEnrollments = Enrollment::whereHas('courseSession', function($q) use ($year, $month) {
                $q->whereYear('session_start_datetime', $year)
                ->whereMonth('session_start_datetime', $month);
            })
            ->where('registration_status', 1)
            ->count();

        // 2. ดึง Top 5 หลักสูตรยอดนิยม
        $topCourses = Course::select('Course.course_name_th')
            ->join('CourseSession', 'Course.course_id', '=', 'CourseSession.course_id')
            ->join('Enrollment', 'CourseSession.course_session_id', '=', 'Enrollment.course_session_id')
            ->whereYear('CourseSession.session_start_datetime', $year)
            ->whereMonth('CourseSession.session_start_datetime', $month)
            ->where('Enrollment.registration_status', 1) // นับเฉพาะที่ลงทะเบียนสำเร็จ
            ->groupBy('Course.course_id', 'Course.course_name_th')
            ->selectRaw('count(Enrollment.enrollment_id) as total_enrollments')
            ->orderByDesc('total_enrollments')
            ->take(5)
            ->get();

        // 3. ดึงสถิติการใช้สถานที่
        $locationTypeStats = CourseSession::whereYear('session_start_datetime', $year)
            ->whereMonth('session_start_datetime', $month)
            ->join('CourseSessionLocation', 'CourseSession.course_session_id', '=', 'CourseSessionLocation.course_session_id')
            ->join('Location', 'CourseSessionLocation.location_id', '=', 'Location.location_id')
            ->select('Location.location_type', DB::raw('count(*) as total'))
            ->groupBy('Location.location_type')
            ->get();

        return view('pages.Report.monthly', compact(
            'totalSessions', 'activeSessions', 'totalEnrollments', 'topCourses', 'year', 'month', 'locationTypeStats'
        ));
    }
}                                   