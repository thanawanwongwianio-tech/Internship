<?php

namespace App\Livewire\Home;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;

class TrainingCard extends Component
{
    use WithPagination;

    // Properties สำหรับเก็บสถานะการค้นหา
    public $search = '';
    public $startDate = '';
    public $endDate = '';

    protected $paginationTheme = 'tailwind';

    // เมื่อมีการพิมพ์ค้นหา ให้กลับไปหน้า 1 เสมอ
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = CourseSession::with(['course', 'locations'])
            ->withCount([
                'enrollments as approved_enrollments_count' => function ($q) {
                    $q->where('registration_status', 1);
                }
            ])
            ->where('session_status', 'open')
            ->whereNull('deleted_at'); // ตรวจสอบว่าไม่ได้ถูกลบ

        // เงื่อนไขการค้นหา
        if ($this->search) {
            $query->whereHas('course', function ($q) {
                $q->where('course_name_th', 'like', '%' . $this->search . '%')
                  ->orWhere('course_name_en', 'like', '%' . $this->search . '%');
            });
        }

        // เงื่อนไขวันที่
        if ($this->startDate) {
            $query->whereDate('session_start_datetime', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('session_start_datetime', '<=', $this->endDate);
        }

        // Logic การจัดลำดับ: เอาที่ยังไม่เต็มขึ้นก่อน -> เอาที่นั่งเหลือน้อยสุดขึ้นก่อน -> ตามด้วยวันที่เริ่ม
        // $sessions = $query->orderByRaw('
        //         CASE
        //             WHEN approved_enrollments_count >= seats_total THEN 1
        //             ELSE 0
        //         END ASC
        //     ')
        //     ->orderByRaw('(seats_total - approved_enrollments_count) ASC')
        //     ->orderBy('session_start_datetime', 'asc')
        $sessions = $query
    // 1️⃣ คอร์สเต็มไว้ล่างสุด
    ->orderByRaw("
        CASE
            WHEN approved_enrollments_count >= seats_total THEN 1
            ELSE 0
        END ASC
    ")

    // 2️⃣ วันที่ใกล้ที่สุด
    ->orderBy('session_start_datetime', 'asc')

    // 3️⃣ ที่นั่งเหลือน้อย
    ->orderByRaw('(seats_total - approved_enrollments_count) ASC')
            ->paginate(9);

        return view('livewire.home.training-card', [
            'sessions' => $sessions
        ]);
    }
}
