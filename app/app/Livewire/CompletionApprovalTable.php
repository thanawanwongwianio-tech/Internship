<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseSession;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Mail;
use App\Mail\TrainingResultMail;

class CompletionApprovalTable extends Component
{
    use WithPagination;

    public $courseSessionId;
    public $search = '';
    protected $paginationTheme = 'tailwind';

    // ตัวแปรเก็บ ID ที่ถูกเลือก
    public $selected = [];
    // Modal state for failing reason
    public $showFailModal = false;
    public $failReason = '';
    public $targetIds = [];

    public function mount($courseSessionId)
    {
        $this->courseSessionId = $courseSessionId;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    // ฟังก์ชันตัดสินผลรายคน
    public function setStatus($enrollmentId, $status)
    {
        $enrollment = Enrollment::findOrFail($enrollmentId);

        // อัปเดตสถานะ (0 = ยังไม่ตัดสิน, 1 = ผ่าน, 2 = ไม่ผ่าน)
        $enrollment->update([
            'completion_status' => $status,
            // ถ้า status เป็น 1 (ผ่าน) ให้สิทธิ์รับวุฒิบัตร (1) แต่ถ้าเป็น 0 หรือ 2 ให้ยกเลิกสิทธิ์ (0)
            'certificate_status' => $status == 1 ? 1 : 0
        ]);

        if ($status == 1 || $status == 2) {
            // 🟢 เตรียมข้อมูลส่งเข้าอีเมล
            $user = $enrollment->user;
            $courseName = $enrollment->courseSession->course->course_name_th ?? $enrollment->courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
            $note = $enrollment->note; // ข้อความ note ที่อาจมีเหตุผลประกอบการตัดสินผล (ถ้ามี)

            // 🟢 สั่งส่งอีเมล! (ไม่ต้องกลัวเว็บค้าง เพราะเราใส่ ShouldQueue ไว้แล้ว ระบบจะเอาไปหย่อนลงตู้ไปรษณีย์ให้ทันที)
            Mail::to($user->email)->send(new TrainingResultMail($user, $courseName, $status == 1 ? 'passed' : 'failed', $note));
        }

        $statusMessage = $status == 1 ? 'ผ่าน' : ($status == 2 ? 'ไม่ผ่าน' : 'ยังไม่ตัดสินผล');
        session()->flash('success', 'เปลี่ยนสถานะเป็น "' . $statusMessage . '" เรียบร้อยแล้ว');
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

            // 🟢 เตรียมข้อมูลส่งเข้าอีเมล
            $user = $enroll->user;
            $courseName = $enroll->courseSession->course->course_name_th ?? $enroll->courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
            $note = $enroll->note; // ข้อความ note ที่อาจมีเหตุผลประกอบการตัดสินผล (ถ้ามี)

            // 🟢 สั่งส่งอีเมล! (ไม่ต้องกลัวเว็บค้าง เพราะเราใส่ ShouldQueue ไว้แล้ว ระบบจะเอาไปหย่อนลงตู้ไปรษณีย์ให้ทันที)
            Mail::to($user->email)->send(new TrainingResultMail($user, $courseName, 'passed', $note));
        }

        session()->flash('success', 'อนุมัติผู้ผ่านการอบรมจำนวน ' . $qualifiedEnrollments->count() . ' คน เรียบร้อยแล้ว');
    }

    // ฟังก์ชันสำหรับอัปเดตสถานะของรายการที่เลือก (Bulk Update)
    public function updateSelectedStatus($status)
    {
        if (empty($this->selected)) {
            return;
        }

        // อัปเดตข้อมูลทั้งหมดที่มี ID อยู่ใน array $selected
        Enrollment::whereIn('enrollment_id', $this->selected)
            ->update([
                'completion_status' => $status,
                // 'certificate_status' => $status == 1 ? 1 : 0
            ]);

        // 🟢 เตรียมข้อมูลส่งเข้าอีเมล
        $enrollments = Enrollment::whereIn('enrollment_id', $this->selected)->get();
        foreach ($enrollments as $enrollment) {
            $user = $enrollment->user;
            $courseName = $enrollment->courseSession->course->course_name_th ?? $enrollment->courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
            $note = $enrollment->note; // ข้อความ note ที่อาจมีเหตุผลประกอบการตัดสินผล (ถ้ามี)

            // 🟢 สั่งส่งอีเมล! (ไม่ต้องกลัวเว็บค้าง เพราะเราใส่ ShouldQueue ไว้แล้ว ระบบจะเอาไปหย่อนลงตู้ไปรษณีย์ให้ทันที)
            Mail::to($user->email)->send(new TrainingResultMail($user, $courseName, $status == 1 ? 'passed' : 'failed', $note));
        }

        // รีเซ็ตค่าที่เลือกและแจ้งเตือน
        $count = count($this->selected);
        $this->selected = [];
        $statusText = $status == 1 ? 'ผ่าน' : 'ไม่ผ่าน';

        session()->flash('success', "อัปเดตสถานะเป็น \"$statusText\" จำนวน $count รายการเรียบร้อยแล้ว");
    }

    public function updatingSearch() { $this->selected = []; }
    public function updatingPage() { $this->selected = []; }

    // เปิด modal ใส่เหตุผลไม่ผ่าน (รับได้ทั้ง single id หรือ array)
    public function openFailModal($ids)
    {
        $this->targetIds = (array) $ids;
        $this->failReason = '';
        $this->showFailModal = true;
    }

    public function confirmFail()
    {
        $this->validate([
            'failReason' => 'required|min:5',
        ]);

        Enrollment::whereIn('enrollment_id', $this->targetIds)
            ->update([
                'completion_status' => 2,
                'fail_reason' => $this->failReason,
            ]);

        // ส่งอีเมลแจ้งผลลัพธ์ให้ผู้เข้าอบรมด้วย (ตามรูปแบบอื่นๆ ในคลาสนี้)
        $enrollments = Enrollment::whereIn('enrollment_id', $this->targetIds)->get();
        foreach ($enrollments as $enrollment) {
            $user = $enrollment->user;
            $courseName = $enrollment->courseSession->course->course_name_th ?? $enrollment->courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
            Mail::to($user->email)->send(new TrainingResultMail($user, $courseName, 'failed', $this->failReason));
        }

        $this->reset(['showFailModal', 'failReason', 'targetIds', 'selected']);
        session()->flash('success', 'อัปเดตสถานะเป็น "ไม่ผ่าน" เรียบร้อยแล้ว');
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
