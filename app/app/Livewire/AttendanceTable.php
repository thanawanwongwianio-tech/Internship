<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;

class AttendanceTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortColumn = 'name';
    public $sortDirection = 'desc';
    public $courseSessionId; // เก็บ ID ไว้เพื่อใช้ Query ในทุกๆ Request

    // ฟังก์ชันนี้จะรัน "ครั้งเดียว" ตอนที่เรียกใช้ Component ครั้งแรก
    public function mount($courseSessionId)
    {
        $this->courseSessionId = $courseSessionId;
    }

    public function render()
    {
        // ใช้ $this->courseSessionId ที่เก็บไว้มา Query
        $session = CourseSession::with([
            'enrollments' => function($query) {
                $query->whereIn('registration_status', ['สำเร็จ', 'approved'])
                    ->when($this->search, function($q) {
                        $q->whereHas('user.information', function($sub) {
                            $sub->where('firstname', 'like', '%' . $this->search . '%')
                                ->orWhere('lastname', 'like', '%' . $this->search . '%');
                        });
                    })
                    ->with(['user.information.title', 'attendances']);
            },
            'checkPoints' => function($query) {
                $query->orderBy('sequence_number', 'asc');
            }
        ])->findOrFail($this->courseSessionId);

        return view('livewire.Attendance.attendance-table', [
            'session' => $session
        ]);
    }
}
