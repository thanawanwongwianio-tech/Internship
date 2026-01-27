<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;
use Illuminate\Support\Facades\DB;

class CourseSessionTable extends Component
{
    use WithPagination;

    // Properties สำหรับเก็บสถานะ (State)
    public $search = '';
    public $filter = 'all';
    public $sortColumn = 'course_session_id';
    public $sortDirection = 'desc';

    // เพิ่ม Property สำหรับเก็บยอดรวมทั้งหมด
    public $totalPendingGlobal = 0;

    // กำหนดให้ใช้ Pagination ธีม Tailwind (ถ้าคุณแก้ใน vendor/pagination/tailwind ไว้แล้ว)
    protected $paginationTheme = 'tailwind';

    // เมื่อค่า search เปลี่ยน ให้กลับไปเริ่มหน้า 1 ใหม่
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // ฟังก์ชันสำหรับสลับการเรียงลำดับ
    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        // 1. เริ่มต้น Query
        $query = CourseSession::query()
            ->select('CourseSession.*')
            ->join('Course', 'CourseSession.course_id', '=', 'Course.course_id')
            ->leftJoin('CourseSessionLocation', 'CourseSession.course_session_id', '=', 'CourseSessionLocation.course_session_id')
            ->leftJoin('Location', 'CourseSessionLocation.location_id', '=', 'Location.location_id')
            ->with(['course', 'locations'])
            // นับคนที่อนุมัติแล้ว (สำหรับแสดง x/y ที่นั่ง)
            ->withCount(['enrollments as approved_enrollments_count' => function ($q) {
                $q->where('registration_status', 1);
            }])
            // นับคนที่ "รออนุมัติ"
            ->withCount(['enrollments as pending_enrollments_count' => function ($q) {
                $q->where('registration_status', 2); 
            }])
            ->whereNull('CourseSession.deleted_at')
            ->groupBy('CourseSession.course_session_id');
        
        // คำนวณยอดรออนุมัติรวมทั้งหมด (สำหรับ Summary Card)
        $this->totalPendingGlobal = CourseSession::whereHas('enrollments', function($q) {
            $q->where('registration_status', 2);
        })->count();

        // 2. เงื่อนไข Search
        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->whereHas('course', function ($q) use ($searchTerm) {
                $q->where('course_name_th', 'LIKE', $searchTerm)
                  ->orWhere('course_name_en', 'LIKE', $searchTerm)
                  ->orWhere('lecturer_name', 'LIKE', $searchTerm);
            })->orWhereHas('locations', function ($q) use ($searchTerm) {
                $q->where('room_name', 'LIKE', $searchTerm);
            });
        }

        // 3. เงื่อนไข Filter (เพิ่ม filter 'pending' เพื่อให้การ์ดกดคลิกได้)
        if ($this->filter === 'open') {
            $query->where('session_status', 'open');
        } elseif ($this->filter === 'close') {
            $query->where('session_status', 'close');
        } elseif ($this->filter === 'pending') {
            $query->having('pending_enrollments_count', '>', 0);
        }

        // 4. การ Sort (ปรับปรุงให้เอา 'รออนุมัติ' ขึ้นก่อนเสมอ)
        // ใช้วิธีเรียงจากจำนวนคนที่รออนุมัติก่อน (DESC) แล้วค่อยตามด้วย Column ที่เลือก
        $query->orderByRaw('pending_enrollments_count > 0 DESC'); 

        if ($this->sortColumn == 'course_name_th') {
            $query->orderByRaw("MIN(Course.course_name_th) {$this->sortDirection}");
        } elseif ($this->sortColumn == 'room_name') {
            $query->orderByRaw("MIN(Location.room_name) {$this->sortDirection}");
        } else {
            $query->orderBy('CourseSession.' . $this->sortColumn, $this->sortDirection);
        }

        return view('livewire.CourseSession.course-session-table', [
            'courseSessions' => $query->paginate(10),
        ]);
    }
}