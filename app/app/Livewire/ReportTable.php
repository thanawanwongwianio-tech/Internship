<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;
use Illuminate\Support\Facades\DB;

class ReportTable extends Component
{
    use WithPagination;

    // Properties สำหรับเก็บสถานะ (State)
    public $search = '';
    public $filterYear = 'all';  // เปลี่ยนชื่อให้ชัดเจน
    public $filterMonth = 'all'; // เปลี่ยนชื่อให้ชัดเจน
    public $sortColumn = 'course_session_id';
    public $sortDirection = 'desc';

    // กำหนดให้ใช้ Pagination ธีม Tailwind (ถ้าคุณแก้ใน vendor/pagination/tailwind ไว้แล้ว)
    protected $paginationTheme = 'tailwind';

    // ดักจับการเปลี่ยนค่าเพื่อ Reset หน้า Pagination
    public function updated($property)
    {
        if (in_array($property, ['search', 'filterYear', 'filterMonth'])) {
            $this->resetPage();
        }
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
        $query = CourseSession::query()
            ->select('CourseSession.*')
            ->join('Course', 'CourseSession.course_id', '=', 'Course.course_id')
            ->leftJoin('CourseSessionLocation', 'CourseSession.course_session_id', '=', 'CourseSessionLocation.course_session_id')
            ->leftJoin('Location', 'CourseSessionLocation.location_id', '=', 'Location.location_id')
            ->with(['course', 'locations'])
            ->withCount(['enrollments as approved_enrollments_count' => function ($q) {
                $q->where('registration_status', 1);
            }])
            ->whereNull('CourseSession.deleted_at')
            ->groupBy('CourseSession.course_session_id');

        // Filter: ปี
        if ($this->filterYear !== 'all') {
            $query->whereYear('session_start_datetime', $this->filterYear);
        }

        // Filter: เดือน
        if ($this->filterMonth !== 'all') {
            $query->whereMonth('session_start_datetime', $this->filterMonth);
        }

        // Search: ชื่อหลักสูตร
        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->whereHas('course', function ($q) use ($searchTerm) {
                $q->where('course_name_th', 'LIKE', $searchTerm)
                  ->orWhere('course_name_en', 'LIKE', $searchTerm);
            });
        }

        // Sorting Logic (เหมือนเดิม)
        if ($this->sortColumn == 'course_name_th') {
            $query->orderByRaw("MIN(Course.course_name_th) {$this->sortDirection}");
        } elseif ($this->sortColumn == 'lecturer_name') {
            $query->orderBy('lecturer_name', $this->sortDirection);
        } elseif ($this->sortColumn == 'room_name') {
            $query->orderByRaw("MIN(Location.room_name) {$this->sortDirection}");
        } else {
            $query->orderBy('CourseSession.' . $this->sortColumn, $this->sortDirection);
        }

        // เตรียมข้อมูลปี (ย้อนหลัง 5 ปี) และเดือนสำหรับ Dropdown
        $years = range(date('Y'), date('Y') - 5);
        $months = [
            '01' => 'มกราคม', '02' => 'กุมภาพันธ์', '03' => 'มีนาคม', '04' => 'เมษายน',
            '05' => 'พฤษภาคม', '06' => 'มิถุนายน', '07' => 'กรกฎาคม', '08' => 'สิงหาคม',
            '09' => 'กันยายน', '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม',
        ];

        return view('livewire.Report.report-table', [
            'courseSessions' => $query->paginate(10),
            'years' => $years,
            'months' => $months
        ]);
    }
}