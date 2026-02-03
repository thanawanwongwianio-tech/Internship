<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;
use App\Models\Enrollment;

class CompletionApprovalTable extends Component
{
    use WithPagination;

    public $courseSessionId;
    public $search = '';
    protected $paginationTheme = 'tailwind';

    public function mount($courseSessionId)
    {
        $this->courseSessionId = $courseSessionId;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    // ฟังก์ชันตัดสินผลรายคน
    public function togglePass($enrollmentId)
    {
        $enrollment = Enrollment::findOrFail($enrollmentId);
        
        // สลับสถานะ 1=ผ่าน, 0=ไม่ผ่าน (ตาม ERD completion_status)
        $newStatus = $enrollment->completion_status == 1 ? 0 : 1;
        
        $enrollment->update([
            'completion_status' => $newStatus,
            'certificate_status' => $newStatus // ถ้าผ่าน ก็ให้สิทธิ์รับวุฒิบัตรทันที
        ]);

        session()->flash('success', 'อัปเดตสถานะของ ' . $enrollment->username . ' เรียบร้อย');
    }

    // ฟังก์ชันอนุมัติทุกคนที่เช็คชื่อครบ (Bulk Approve)
    public function approveAllQualified()
    {
        $session = CourseSession::find($this->courseSessionId);
        $checkNumRequired = $session->check_num ?? 0;

        // ดึงรายชื่อที่เช็คชื่อครบ แต่ยังไม่ถูกตัดสินผล
        $qualifiedEnrollments = Enrollment::where('course_session_id', $this->courseSessionId)
            ->where('registration_status', 1)
            ->withCount('attendances')
            ->get()
            ->filter(function($enrollment) use ($checkNumRequired) {
                return $enrollment->attendances_count >= $checkNumRequired;
            });

        foreach ($qualifiedEnrollments as $enroll) {
            $enroll->update([
                'completion_status' => 1,
                'certificate_status' => 1
            ]);
        }

        session()->flash('success', 'อนุมัติผู้ผ่านการอบรมจำนวน ' . $qualifiedEnrollments->count() . ' คน เรียบร้อยแล้ว');
    }

    public function render()
    {
        $session = CourseSession::withCount('checkPoints')->findOrFail($this->courseSessionId);

        $query = Enrollment::query()
            ->where('course_session_id', $this->courseSessionId)
            ->where('registration_status', 1)
            ->withCount('attendances');

        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('user.information', function($sub) use ($searchTerm) {
                    $sub->where('firstname', 'LIKE', $searchTerm)
                        ->orWhere('lastname', 'LIKE', $searchTerm);
                })->orWhere('username', 'LIKE', $searchTerm);
            });
        }

        return view('livewire.CompletionApproval.completion-approval-table', [
            'enrollments' => $query->with(['user.information', 'attendances'])->paginate(15),
            'totalCheckPoints' => $session->check_points_count
        ]);
    }
}