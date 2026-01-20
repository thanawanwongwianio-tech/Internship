<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class EnrollmentTable extends Component
{
    use WithPagination;

    // 1. ประกาศตัวแปร Public เพื่อรับค่าจาก Blade
    public $courseSessionId; 

    // 2. ใช้ฟังก์ชัน mount เพื่อรับค่าครั้งแรกที่ Component ถูกสร้าง
    public function mount($courseSessionId)
    {
        $this->courseSessionId = $courseSessionId;
    }

    public function render()
    {
        // 1. เริ่มต้น Query
        $query = Enrollment::query()
            ->select('Enrollment.*')
            // 1. Join ตาราง User ตามความสัมพันธ์ 1:N ใน ERD
            ->join('User', 'Enrollment.username', '=', 'User.username')
            // 2. Join ตาราง UserInformation ตามความสัมพันธ์ 1:1 กับ User
            ->join('UserInformation', 'User.username', '=', 'UserInformation.username')
            // 3. Join ตาราง Faculty ตามความสัมพันธ์ 1:N กับ UserInformation
            ->leftJoin('Faculty', 'UserInformation.faculty_id', '=', 'Faculty.faculty_id')
            
            // เงื่อนไขเดิมของคุณ
            ->where('Enrollment.course_session_id', $this->courseSessionId)
            ->where('Enrollment.registration_status', '=', '1') // เฉพาะที่อนุมัติเท่านั้น
            
            // 4. Eager Loading ข้อมูลที่สัมพันธ์กัน เพื่อให้เรียกใช้ใน Blade ได้ง่ายและไม่เกิดปัญหา N+1 Query
            ->with([
                'user.information.faculty', 
                'user.information.title', // (แถม) ดึงคำนำหน้าชื่อมาด้วยตามที่ปรากฏใน ERD
                'attendances' // (แถม) ดึงข้อมูลการเข้าร่วมอบรมมาด้วย
            ])
            
            ->orderBy('Enrollment.enrollment_id', 'desc');

        // เก็บ totalCheckPoints เพื่อส่งไปยัง Blade
        $sessionCheckPoints = DB::table('CourseSession')
            ->join('SessionCheckPoint', 'CourseSession.course_session_id', '=', 'SessionCheckPoint.course_session_id')
            ->where('CourseSession.course_session_id', $this->courseSessionId)
            ->count();

        return view('livewire.Enrollment.enrollment-table', [
            'enrollments' => $query->paginate(10),
            'totalCheckPoints' => $sessionCheckPoints,
        ]);
    }
}