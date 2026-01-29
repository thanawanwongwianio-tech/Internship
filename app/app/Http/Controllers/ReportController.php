<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CourseSession;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Exports\CourseParticipantExport;
use Maatwebsite\Excel\Facades\Excel;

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
        // 1. กำหนดช่วงเริ่มต้นและสิ้นสุดของเดือนที่เลือก
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));
        
        $startDate = \Carbon\Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth();

        // 2. Query หลักสูตรที่มีการดำเนินกิจกรรมภายในเดือนนี้ (ไม่ว่าจะเริ่มหรือจบตอนไหน)
        $sessionsQuery = CourseSession::where(function ($q) use ($startDate, $endDate) {
                $q->where('session_start_datetime', '<=', $endDate)
                ->where('session_end_datetime', '>=', $startDate);
            })
            ->whereNull('deleted_at');

        // --- ส่วนของสถิติ (Statistics Cards) ---
        
        // นับจำนวนรอบที่มีการสอนจริงในเดือนนี้
        $totalSessions = (clone $sessionsQuery)->count();

        // นับจำนวนการอบรมที่ยังดำเนินอยู่ในเดือนนี้ (สำหรับดู Active Training)
        $activeSessions = (clone $sessionsQuery)->where('session_status', 'open')->count();
        
        // นับจำนวนหลักสูตรใหม่ที่ "เริ่ม" ในเดือนนี้ (สำหรับดู New Launch)
        $newSessions = (clone $sessionsQuery)->whereBetween('session_start_datetime', [$startDate, $endDate])->count();

        // ยอดผู้ลงทะเบียน (นับจากรอบที่คาบเกี่ยวในเดือนนี้)
        $totalEnrollments = Enrollment::whereIn('course_session_id', $sessionsQuery->pluck('course_session_id'))
            ->where('registration_status', 1)
            ->count();
        
        // --- ส่วนของกราฟ (Charts) ---

        // Top 5 หลักสูตร (ใช้ Query เดียวกันเพื่อให้ตัวเลขตรงกัน)
        $topCourses = Course::select('Course.course_name_th')
            ->join('CourseSession', 'Course.course_id', '=', 'CourseSession.course_id')
            ->join('Enrollment', 'CourseSession.course_session_id', '=', 'Enrollment.course_session_id')
            ->whereIn('CourseSession.course_session_id', (clone $sessionsQuery)->pluck('course_session_id'))
            ->where('Enrollment.registration_status', 1)
            ->groupBy('Course.course_id', 'Course.course_name_th')
            ->selectRaw('count(Enrollment.enrollment_id) as total_enrollments')
            ->orderByDesc('total_enrollments')
            ->take(5)
            ->get();

        // สถิติ Onsite vs Online
        $locationTypeStats = CourseSession::whereIn('CourseSession.course_session_id', (clone $sessionsQuery)->pluck('course_session_id'))
            ->join('CourseSessionLocation', 'CourseSession.course_session_id', '=', 'CourseSessionLocation.course_session_id')
            ->join('Location', 'CourseSessionLocation.location_id', '=', 'Location.location_id')
            ->select('Location.location_type', DB::raw('count(*) as total'))
            ->groupBy('Location.location_type')
            ->get();

        // --- สถิติการลงทะเบียนรายวันในเดือนนั้น ---
        $dailyRegistrations = Enrollment::whereIn('course_session_id', (clone $sessionsQuery)->pluck('course_session_id'))
            ->whereBetween('registration_date', [$startDate, $endDate]) // นับเฉพาะคนที่มากดลงทะเบียนภายในเดือนนี้จริง ๆ
            ->where('registration_status', 1)
            ->select(DB::raw('DATE(registration_date) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // เตรียมข้อมูลสำหรับส่งไปที่ View (จัด Format วันที่ให้ JS อ่านง่าย)
        $dailyLabels = [];
        $dailyData = [];

        // วนลูปสร้างวันที่ตั้งแต่วันที่ 1 จนถึงวันสุดท้ายของเดือน เพื่อให้กราฟแสดงครบทุกวันแม้บางวันจะไม่มีคนลงทะเบียน
        for ($date = clone $startDate; $date->lte($endDate); $date->addDay()) {
            $currentDate = $date->format('Y-m-d');
            $dailyLabels[] = $date->locale('th')->translatedFormat('j M'); // เช่น "1 ม.ค."
            
            // หาว่าวันที่นี้มียอดลงทะเบียนไหม ถ้าไม่มีให้เป็น 0
            $found = $dailyRegistrations->where('date', $currentDate)->first();
            $dailyData[] = $found ? $found->total : 0;
        }

        // 2. เตรียมข้อมูลสำหรับ Dropdown Filter
        $years = range(date('Y'), date('Y') - 5); // รายการปีย้อนหลัง 5 ปี
        $months = [
            '01' => 'มกราคม', '02' => 'กุมภาพันธ์', '03' => 'มีนาคม', '04' => 'เมษายน',
            '05' => 'พฤษภาคม', '06' => 'มิถุนายน', '07' => 'กรกฎาคม', '08' => 'สิงหาคม',
            '09' => 'กันยายน', '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม',
        ];

        // ข้อมูลหลักสูตรสำหรับตารางสรุป (Summary Table)
        $groupedCourses = Course::join('CourseSession', 'Course.course_id', '=', 'CourseSession.course_id')
            ->leftJoin('Enrollment', 'CourseSession.course_session_id', '=', 'Enrollment.course_session_id')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where('session_start_datetime', '<=', $endDate)
                ->where('session_end_datetime', '>=', $startDate);
            })
            ->whereNull('CourseSession.deleted_at')
            ->select(
                'Course.course_name_th',
                'Course.course_name_en',
                DB::raw('COUNT(DISTINCT CourseSession.course_session_id) as session_count'), // จัดกี่ครั้ง
                DB::raw('SUM(CourseSession.seats_total) as total_seats'), // ที่นั่งรวมทั้งหมด
                DB::raw('COUNT(CASE WHEN Enrollment.registration_status = 1 THEN 1 END) as total_approved') // ผู้สมัครรวมทั้งหมด
            )
            ->groupBy('Course.course_id', 'Course.course_name_th', 'Course.course_name_en')
            ->orderByDesc('total_approved')
            ->get();

        return view('pages.Report.monthly', compact(
            'totalSessions', 'activeSessions', 'newSessions', 'totalEnrollments', 'topCourses', 
            'locationTypeStats', 'year', 'month', 'dailyLabels', 'dailyData', 'years', 'months', 'groupedCourses'
        ));
    }

    public function exportMonthly(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));
        
        $startDate = \Carbon\Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $exportData = Course::whereHas('sessions', function($q) use ($startDate, $endDate) {
                $q->where('session_start_datetime', '<=', $endDate)
                ->where('session_end_datetime', '>=', $startDate)
                ->whereNull('deleted_at');
            })
            ->with(['sessions' => function($q) use ($startDate, $endDate) {
                $q->where('session_start_datetime', '<=', $endDate)
                ->where('session_end_datetime', '>=', $startDate)
                ->withCount(['enrollments as approved_count' => function($query) {
                    $query->where('registration_status', 1);
                }]);
            }])
            ->get()
            ->map(function($course) {
                $totalSeats = $course->sessions->sum('seats_total');
                $totalApproved = $course->sessions->sum('approved_count');
                return [
                    'name' => $course->course_name_th,
                    'sessions' => $course->sessions->count(),
                    'approved' => $totalApproved,
                    'seats' => $totalSeats,
                    'fill_rate' => $totalSeats > 0 ? number_format(($totalApproved / $totalSeats) * 100, 2) : '0.00'
                ];
            });

        $fileName = "รายงานสรุปการอบรม_" . $month . "_" . ($year + 543) . ".xlsx";
        return Excel::download(new \App\Exports\MonthlyReportExport($exportData, "สรุปรายเดือน"), $fileName);
    }

    public function exportCourseSession(Request $request)
    {   
        $year = $request->get('year', 'all');
        $month = $request->get('month', 'all');

        $exportData = CourseSession::with(['course', 'enrollments', 'locations'])
            ->when($year !== 'all', function ($q) use ($year) {
                return $q->whereYear('session_start_datetime', $year);
            })
            ->when($month !== 'all', function ($q) use ($month) {
                return $q->whereMonth('session_start_datetime', $month);
            })
            ->whereNull('deleted_at')
            ->get()
            ->map(function($session) {
                $approvedCount = $session->enrollments->where('registration_status', 1)->count();
                $totalSeats = $session->seats_total;
                $fillRate = $totalSeats > 0 ? number_format(($approvedCount / $totalSeats) * 100, 2) : '0.00';
                return [
                    'session_id' => $session->course_session_id,
                    'course_name_th' => $session->course->course_name_th,
                    'course_name_en' => $session->course->course_name_en,
                    'lecturer_name' => $session->lecturer_name,
                    'locations' => $session->locations->pluck('room_name')->join(', '),
                    'session_start_datetime' => $session->session_start_datetime,
                    'session_end_datetime' => $session->session_end_datetime,
                    'seats_total' => $session->seats_total,
                    'approved_count' => $approvedCount,
                    'fill_rate' => $fillRate,
                ];
            });

        $fileName = ($year === 'all' && $month === 'all') 
            ? "รายงานหลักสูตรอบรม_ทั้งหมด.xlsx"
            : ($month === 'all' 
                ? "รายงานหลักสูตรอบรม_ปี_" . ($year + 543) . ".xlsx"
                : "รายงานหลักสูตรอบรม_" . $month . "_" . ($year + 543) . ".xlsx"
            );

        return Excel::download(new \App\Exports\CourseSessionReportExport($exportData, "รายงานหลักสูตรอบรม"), $fileName);
    } 

    public function exportParticipants(Request $request)
    {
        $session = CourseSession::with('course')->findOrFail($request->course_session_id);
    
        // ตั้งชื่อไฟล์: รายชื่อผู้สมัคร_ชื่อหลักสูตร_วันที่.xlsx
        $fileName = 'Participants_' . str_replace(' ', '_', $session->course->course_name_th) . '_' . date('Ymd') . '.xlsx';

        return Excel::download(new CourseParticipantExport($request->course_session_id), $fileName);
    }
}