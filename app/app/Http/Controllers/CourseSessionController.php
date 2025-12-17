<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;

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
        $allowedColumns = ['course_session_id', 'course_name_th', 'session_start_datetime', 'session_end_datetime'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'course_session_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 2. เริ่มต้น Query Builder
        $query = CourseSession::with(['course','locations'])->withCount('enrollments')->where('deleted_at', null);
        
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

        // 5. ดึงข้อมูลพร้อม Sort และ Pagination
        // ใช้ $query แทน Course::
        $courseSessions = $query->orderBy($sortColumn, $sortDirection)->paginate(10);

        return view('pages.CourseSession.index', compact('courseSessions', 'sortColumn', 'sortDirection', 'search', 'filter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.CourseSession.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        
    }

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
        // รับค่า status ที่ส่งมา (true/false) แล้วแปลงเป็น string ตาม database ของคุณ
        // ใน DB คุณใช้ 'open' กับ 'closed' (อ้างอิงจากไฟล์ SQL)
        $session->session_status = $request->status == 'true' ? 'open' : 'closed';
        $session->save();

        return response()->json(['success' => true, 'new_status' => $session->session_status]);
    }
}