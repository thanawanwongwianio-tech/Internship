<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;
use App\Models\Enrollment;

class AttendanceTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortColumn = 'course_session_id';
    public $sortDirection = 'desc';
    public $courseSessionId; // เก็บ ID ไว้เพื่อใช้ Query ในทุกๆ Request

    // ฟังก์ชันนี้จะรัน "ครั้งเดียว" ตอนที่เรียกใช้ Component ครั้งแรก
    public function mount($courseSessionId)
    {
        $this->courseSessionId = $courseSessionId;
    }

    // เมื่อค่า $search เปลี่ยน ให้กระโดดกลับไปหน้า 1 เสมอ
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 1. ดึงข้อมูล Session และ Checkpoints ตามปกติ
        $session = CourseSession::with(['checkPoints' => function($query) {
            $query->orderBy('sequence_number', 'asc');
        }])->findOrFail($this->courseSessionId);

        // 2. สร้าง Query สำหรับ Enrollment โดยเริ่มจาก Query Builder
        // วิธีนี้จะช่วยให้แยก Logic ของการ Search ออกมาได้ชัดเจนเหมือนตัวอย่างที่คุณให้มา
        $query = Enrollment::query()
            ->where('course_session_id', $this->courseSessionId)
            ->whereIn('registration_status', [1, 'approved']); // เฉพาะคนที่อนุมัติแล้ว

        // 3. เงื่อนไข Search (ปรับตามรูปแบบที่ใช้งานได้)
        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            
            // ใช้ closure เพื่อหุ้มกลุ่มของ OR ไว้ ไม่ให้ไปตีกับ where ด้านบน
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('user.information', function($sub) use ($searchTerm) {
                    $sub->where('firstname', 'LIKE', $searchTerm)
                        ->orWhere('lastname', 'LIKE', $searchTerm);
                })
                ->orWhere('username', 'LIKE', $searchTerm);
            });
        }

        // 4. Eager Load ความสัมพันธ์ที่ต้องใช้ในตาราง
        $enrollments = $query->with(['user.information.title', 'attendances'])
            ->paginate(10);

        return view('livewire.Attendance.attendance-table', [
            'session' => $session,
            'enrollments' => $enrollments,
        ]);
    }
}