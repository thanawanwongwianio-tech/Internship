<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'enrollment_id');
        $sortDirection = $request->get('direction', 'asc');
        $search = $request->get('search');
        $filter = $request->get('filter', 'all');

        // ตรวจสอบ $sortColumn และ $sortDirection
        $allowedColumns = ['enrollment_id', 'registration_date', 'registration_status'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'enrollment_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 2. เริ่มต้น Query Builder
        $query = Enrollment::where('deleted_at', null);

        // 3. เงื่อนไข Search (ถ้ามีคำค้นหา)
        if ($search) {
            // ใช้ where() และ orWhere() เพื่อค้นหาใน 2 คอลัมน์พร้อมกัน
            $query->where(function ($q) use ($search) {
                $searchTerm = '%' . $search . '%';
                $q->where('registration_status', 'LIKE', $searchTerm)
                ->orWhere('completion_status', 'LIKE', $searchTerm);
            });
        }

        // *** 4. เงื่อนไข Filter สถานะ ***
        if ($filter === 'completed') {
            $query->where('completion_status', 1);
        } elseif ($filter === 'incomplete') {
            $query->where('completion_status', 0);
        }

        // 5. ดึงข้อมูลพร้อม Sort และ Pagination
        // ใช้ $query แทน Enrollment::
        $enrollments = $query->orderBy($sortColumn, $sortDirection)->paginate(10);

        return view('pages.Enrollment.index', compact('enrollments', 'sortColumn', 'sortDirection', 'search', 'filter'));;      
    }
}
