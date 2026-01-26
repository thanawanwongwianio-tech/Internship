<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'course_id');
        $sortDirection = $request->get('direction', 'desc');
        $search = $request->get('search');
        $filter = $request->get('filter', 'all');

        // ตรวจสอบ $sortColumn และ $sortDirection
        $allowedColumns = ['course_id', 'course_name_th', 'course_name_en'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'course_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 2. เริ่มต้น Query Builder
        $query = Course::where('deleted_at', null);
        
        // 3. เงื่อนไข Search (ถ้ามีคำค้นหา)
        if ($search) {
            // ใช้ where() และ orWhere() เพื่อค้นหาใน 2 คอลัมน์พร้อมกัน
            $query->where(function ($q) use ($search) {
                $searchTerm = '%' . $search . '%';
                $q->where('course_name_th', 'LIKE', $searchTerm)
                ->orWhere('course_name_en', 'LIKE', $searchTerm);
            });
        }

        // *** 4. เงื่อนไข Filter สถานะ ***
        if ($filter === 'open') {
            $query->where('status', 1);
        } elseif ($filter === 'close') {
            $query->where('status', 0);
        }

        // 5. ดึงข้อมูลพร้อม Sort และ Pagination
        // ใช้ $query แทน Course::
        $courses = $query->orderBy($sortColumn, $sortDirection)->paginate(10);

        return view('pages.Course.index', compact('courses', 'sortColumn', 'sortDirection', 'search', 'filter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.Course.form', ['course' => null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_name_th' => 'required|string|max:255',
            'course_name_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'language' => 'required|in:th,en',
        ]);
        $validated['status'] = $request->input('status') ? 1 : 0;
        $validated['created_at'] = now();

        $course = Course::create($validated);
        return redirect()->route('course.index')->with('success', 'Course created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $course = Course::findOrFail($id);
        echo "<script>";
        echo "console.log(" . json_encode($course) . ");";
        echo "</script>";
        return view('pages.Course.form', ['course' => $course]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'course_name_th' => 'required|string|max:255',
            'course_name_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'language' => 'required|in:th,en',
        ]);
        $validated['status'] = $request->input('status') ? 1 : 0;

        $course = Course::findOrFail($id);
        $course->update($validated);
        return redirect()->route('course.index')->with('success', 'Course updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $course = Course::findOrFail($id);
        $course['deleted_at'] = now();
        $course->save();
        return redirect()->route('course.index')->with('success', 'Course deleted successfully');
    }
}
