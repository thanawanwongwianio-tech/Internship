<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Enrollment;
// use App\Models\CourseSession;
// use Illuminate\Support\Facades\Schema;
// use Illuminate\Support\Facades\Auth;

// class EnrollmentController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index(Request $request)
//     {
//         $sortColumn = $request->get('sort', 'enrollment_id');
//         $sortDirection = $request->get('direction', 'asc');
//         $search = $request->get('search');
//         $filter = $request->get('filter', 'all');

//         // ตรวจสอบ $sortColumn และ $sortDirection
//         $allowedColumns = ['enrollment_id', 'registration_date', 'registration_status'];
//         if (!in_array($sortColumn, $allowedColumns)) {
//             $sortColumn = 'enrollment_id';
//         }

//         if (!in_array($sortDirection, ['asc', 'desc'])) {
//             $sortDirection = 'asc';
//         }

//         // 2. เริ่มต้น Query Builder
//         $query = Enrollment::with(['courseSession.course']);
//         // Only filter by deleted_at if the column exists (table may not use soft deletes)
//         if (Schema::hasColumn((new Enrollment)->getTable(), 'deleted_at')) {
//             $query->whereNull('deleted_at');
//         }

//         // 3. เงื่อนไข Search (ถ้ามีคำค้นหา)
//         if ($search) {
//             // ใช้ where() และ orWhere() เพื่อค้นหาใน 2 คอลัมน์พร้อมกัน
//             $query->where(function ($q) use ($search) {
//                 $searchTerm = '%' . $search . '%';
//                 $q->where('registration_status', 'LIKE', $searchTerm)
//                 ->orWhere('completion_status', 'LIKE', $searchTerm);
//             });
//         }

//         // *** 4. เงื่อนไข Filter สถานะ ***
//         if ($filter === 'completed') {
//             $query->where('completion_status', 1);
//         } elseif ($filter === 'incomplete') {
//             $query->where('completion_status', 0);
//         }

//     if ($filter === 'success') {
//         $query->where('registration_status', 'สำเร็จ');
//     } elseif ($filter === 'pending') {
//         $query->where('registration_status', 'รอยืนยัน');
//     } elseif ($filter === 'cancelled') {
//         $query->where('registration_status', 'ยกเลิก');
//         }

//         // 5. ดึงข้อมูลพร้อม Sort และ Pagination
//         // ใช้ $query แทน Enrollment::
//         $enrollments = $query->orderBy($sortColumn, $sortDirection)->paginate(10);

//         return view('pages.statusenrollment', compact('enrollments', 'sortColumn', 'sortDirection', 'search', 'filter'));;
//     }
// }
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user(); // ผู้ใช้ปัจจุบัน

        $sortColumn = $request->get('sort', 'enrollment_id');
        $sortDirection = $request->get('direction', 'asc');
        $search = $request->get('search');
        $filter = $request->get('filter', 'all');

        $allowedColumns = ['enrollment_id', 'registration_date', 'registration_status'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'enrollment_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 1. เริ่ม Query
        $query = Enrollment::with(['courseSession.course','courseSession.locations']);

        // 2. จำกัดการเห็นข้อมูลตาม role
        // role_id = 3 คือ user → เห็นเฉพาะของตัวเอง
        if (in_array($user->role_id, [3,2,1])) {
            $query->where('username', $user->username);
        }
        // admin / superadmin ไม่ต้อง where เพิ่ม

        // 3. Search
    if ($search) {
        $query->where(function ($q) use ($search) {
            $searchTerm = '%' . $search . '%';
            $q->where('registration_status', 'LIKE', $searchTerm)
              ->orWhereHas('courseSession.course', function ($q2) use ($searchTerm) {
                  $q2->where('course_name_th', 'LIKE', $searchTerm)
                     ->orWhere('course_name_en', 'LIKE', $searchTerm);
              });
        });
    }

        // 4. Filter
        if ($filter === 'completed') {
            $query->where('completion_status', 1);
        } elseif ($filter === 'incomplete') {
            $query->where('completion_status', 0);
        } elseif ($filter === 'success') {
            $query->where('registration_status', 1);
        } elseif ($filter === 'pending') {
            $query->where('registration_status', 2);
        } elseif ($filter === 'cancelled') {
            $query->where('registration_status', 3);
        }

        // 5. Pagination
        $enrollments = $query
            ->orderBy($sortColumn, $sortDirection)
            ->paginate(10)
            ->withQueryString();
        // $enrollments = $query->paginate(10)->appends($request->all());

            // ✅ ถ้าเป็น AJAX → ส่งเฉพาะ table
    if ($request->ajax()) {
    return view('pages.statusenrollment', [
        'enrollments' => $enrollments
    ])->render();
}


        return view(
            'pages.statusenrollment',
            compact('enrollments', 'sortColumn', 'sortDirection', 'search', 'filter')
        );
    }

public function cancel(Request $request, Enrollment $enrollment)
{
    $user = Auth::user();

    // user ธรรมดา ยกเลิกได้เฉพาะของตัวเอง (Logic เดิม)
    if ($user->role_id == 3 && $enrollment->username !== $user->username) {
        abort(403);
    }

    // ถ้าเคยยกเลิกแล้ว (Logic เดิม)
    if ($enrollment->registration_status == 3) {
        return back()->with('error', 'รายการนี้ถูกยกเลิกไปแล้ว');
    }

    // Validate: บังคับกรอก note ทั้ง User และ Admin
    $request->validate([
        'note' => 'required|string|max:255',
    ]);

    // กำหนดค่า cancel_by
    // ถ้าเป็น Role 3 ให้เป็น 'user'
    // ถ้าไม่ใช่ (เป็น Admin) ให้เป็น 'admin'
    $cancelBy = $user->role_id == 3 ? 'user' : 'admin';

    $enrollment->update([
        'registration_status' => 3,
        'cancel_by' => $cancelBy,
        'note' => $request->note,
    ]);

    return back()->with('success', 'ยกเลิกการลงทะเบียนเรียบร้อยแล้ว');
}
public function historyenrollment(Request $request)
{
    $user = Auth::user();
    $now = Carbon::now();
    $search = $request->get('search');

    $query = Enrollment::with(['courseSession.course'])
        ->where('username', $user->username)

        // เคยลงทะเบียนสำเร็จ
        ->where('registration_status', 1)

        // session จบแล้ว
        ->whereHas('courseSession', function ($q) use ($now) {
            $q->whereNotNull('session_end_datetime')
              ->where('session_end_datetime', '<', $now);
        });

    // 🔍 Search
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->whereHas('courseSession.course', function ($q2) use ($search) {
                $q2->where('course_name_th', 'LIKE', "%{$search}%")
                   ->orWhere('course_name_en', 'LIKE', "%{$search}%");
            });
        });
    }

    $enrollments = $query
        ->orderByDesc('enrollment_id')
        ->paginate(10)
        ->withQueryString();

  // ✅ ถ้าเป็น AJAX → ส่งเฉพาะ table
    if ($request->ajax()) {
        return view('pages.historyenrollment', compact('enrollments'))->render();}

    return view('pages.historyenrollment', compact('enrollments', 'search'));
}
public function events()
{
    $sessions = \App\Models\CourseSession::with('course')->get();

    return response()->json(
        $sessions->map(fn ($s) => [
            'title' => $s->course->course_name_th,
            'start' => \Carbon\Carbon::parse($s->session_start_datetime)->toDateString(),
            'end'   => \Carbon\Carbon::parse($s->session_start_datetime)->addDay()->toDateString(),
            'allDay' => true,
        ])
    );
}
public function coursesByDate($date)
{
    $sessions = \App\Models\CourseSession::with('course', 'locations')
        ->whereDate('session_start_datetime', $date)
        ->get();

    return view('pages.Homepage.calendar_by_date', compact('sessions', 'date'));
}


}
