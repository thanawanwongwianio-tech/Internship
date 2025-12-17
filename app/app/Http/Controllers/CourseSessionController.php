<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;
use App\Models\Course;
use App\Models\Location;

class CourseSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'course_session_id');
        $sortDirection = $request->get('direction', 'asc');
        $search = $request->get('search');
        $filter = $request->get('filter', 'all');

        // ตรวจสอบ $sortColumn และ $sortDirection
        $allowedColumns = ['course_session_id', 'course_name_th', 'room_name', 'session_start_datetime', 'session_end_datetime'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'course_session_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 1. เริ่มต้น Query
        $query = CourseSession::query()
            ->select('CourseSession.*') 
            // Join ตาราง Course (One-to-Many)
            ->join('Course', 'CourseSession.course_id', '=', 'Course.course_id')
            // Join ตารางตัวกลาง (Many-to-Many) - ใช้ leftJoin เพื่อให้ Session ที่ไม่มีสถานที่ยังคงแสดงผล
            ->leftJoin('CourseSessionLocation', 'CourseSession.course_session_id', '=', 'CourseSessionLocation.course_session_id')
            // Join ไปที่ตาราง Location จริงๆ
            ->leftJoin('Location', 'CourseSessionLocation.location_id', '=', 'Location.location_id')
            
            ->with(['course', 'locations']) // Eager load เพื่อใช้ใน Blade
            ->withCount('enrollments')
            ->where('CourseSession.deleted_at', null)
            // ใช้ groupBy เพื่อป้องกันกรณี 1 Session มีหลายสถานที่แล้วทำให้แถวในตารางเบิ้ล
            ->groupBy('CourseSession.course_session_id');
        
        // 3. เงื่อนไข Search (ถ้ามีคำค้นหา)
        if ($search) {
            $searchTerm = '%' . $search . '%';
            // ใช้ where() และ orWhere() เพื่อค้นหาใน 2 คอลัมน์พร้อมกัน
            $query->whereHas('course', function ($q) use ($searchTerm) {
                // $q คือ Query Builder ที่กำลังทำงานกับตาราง Course
                $q->where('course_name_th', 'LIKE', $searchTerm)
                ->orWhere('course_name_en', 'LIKE', $searchTerm);
            });
        }

        // *** 4. เงื่อนไข Filter สถานะ ***
        if ($filter === 'open') {
            $query->where('session_status', 'open');
        } elseif ($filter === 'close') {
            $query->where('session_status', 'closed');
        }

        // 2. ตรวจสอบการ Sort
        if ($sortColumn == 'course_name_th') {
            // ใช้ MIN หรือ MAX เพื่อหลบเลี่ยง only_full_group_by
            $query->orderByRaw("MIN(Course.course_name_th) {$sortDirection}");
        } elseif ($sortColumn == 'room_name') {
            $query->orderByRaw("MIN(Location.room_name) {$sortDirection}");
        } elseif (in_array($sortColumn, ['session_start_datetime', 'session_end_datetime', 'course_session_id'])) {
            $query->orderBy('CourseSession.' . $sortColumn, $sortDirection);
        }

        $courseSessions = $query->paginate(10);

        return view('pages.CourseSession.index', compact('courseSessions', 'sortColumn', 'sortDirection', 'search', 'filter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $locations = Location::where('deleted_at', null)->get();
        $courses = Course::where('deleted_at', null)->get();

        return view('pages.CourseSession.add', ['courseSession' => null, 'locations' => $locations, 'courses' => $courses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lecturer_name' => 'nullable|string|max:255',
            'online_link' => 'nullable|url|max:500',
            'session_start_datetime' => 'required|date',
            'session_end_datetime' => 'required|date|after:session_start_datetime',
            'registration_start_datetime' => 'required|date',
            'registration_end_datetime' => 'required|date|after:registration_start_datetime',
            'cancellation_deadline_days' => 'nullable|integer|min:0',
            'seats_total' => 'required|integer|min:1',
            'attendance_check' => 'required|boolean',
        ]);
        $validated['session_status'] = 'open';
        $validated['created_at'] = now();

        $courseSession = CourseSession::create($validated);
        return redirect()->route('course-session.index')->with('success', 'Course Session created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $courseSession = CourseSession::findOrFail($id);
        echo "<script>";
        echo "console.log(" . json_encode($courseSession) . ");";
        echo "</script>";
        return view('pages.CourseSession.edit_course_session', ['courseSession' => $courseSession]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'lecturer_name' => 'nullable|string|max:255',
            'online_link' => 'nullable|url|max:500',
            'session_start_datetime' => 'required|date',
            'session_end_datetime' => 'required|date|after:session_start_datetime',
            'registration_start_datetime' => 'required|date',
            'registration_end_datetime' => 'required|date|after:registration_start_datetime',
            'cancellation_deadline_days' => 'nullable|integer|min:0',
            'seats_total' => 'required|integer|min:1',
            'attendance_check' => 'required|boolean',
        ]);

        $courseSession = CourseSession::findOrFail($id);
        $courseSession->update($validated);
        return redirect()->route('course-session.index')->with('success', 'Course Session updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $courseSession = CourseSession::findOrFail($id);
        $courseSession['deleted_at'] = now();
        $courseSession->save();
        return redirect()->route('course-session.index')->with('success', 'Course Session deleted successfully');
    }

    /**
     * แสดงรายละเอียดของ Course Session ที่เลือก
     */
    public function show(int $id)
    {
        // ดึงข้อมูล CourseSession พร้อม Course, Locations และ Enrollments
        $courseSession = CourseSession::with(['course', 'locations', 'enrollments'])
            ->findOrFail($id);

        return view('pages.CourseSession.info_course_session', compact('courseSession'));
    }

    public function toggleStatus(Request $request, $id)
    {
        $session = CourseSession::findOrFail($id);
        // รับค่า status ที่ส่งมา (true/false) แล้วแปลงเป็น string
        $session->session_status = $request->status == 'true' ? 'open' : 'closed';
        $session->save();

        return response()->json(['success' => true, 'new_status' => $session->session_status]);
    }

    public function getLocationsByType($type)
    {
        // ดึงเฉพาะห้องที่ตรงกับประเภทที่เลือก (onsite/online)
        $locations = Location::where('location_type', $type)
            ->where('is_active', 1)
            ->get();
        return response()->json($locations);
    }

    public function getLocationSchedule($id)
    {
        // ดึงข้อมูลการใช้ห้องจากตาราง CourseSession ที่เชื่อมกับ Location นี้
        // โดยดึงเฉพาะรอบที่ยังไม่จบ (End Date > Now)
        $location = Location::with(['courseSessions' => function($q) {
            $q->where('session_end_datetime', '>=', now())
            ->whereNull('deleted_at');
        }])->findOrFail($id);

        // แปลง Format วันที่ใน Collection ก่อนส่งออก
        $formattedSessions = $location->courseSessions->map(function ($session) {
            return [
                'start' => \Carbon\Carbon::parse($session->session_start_datetime)
                            ->locale('th')
                            ->translatedFormat('j F Y H:i น.'),
                'end' => \Carbon\Carbon::parse($session->session_end_datetime)
                            ->locale('th')
                            ->translatedFormat('j F Y H:i น.'),
            ];
        });

        return response()->json($formattedSessions);
    }
}