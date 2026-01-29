<?php

namespace App\Exports;

use App\Models\CourseSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CourseParticipantExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $sessionId;
    protected $rowNumber = 0;
    protected $totalCheckpoints = 0;

    public function __construct($sessionId)
    {
        $this->sessionId = $sessionId;
        // ดึงจำนวนจุดเช็คชื่อทั้งหมดจากตาราง SessionCheckPoint ตาม ERD
        $session = CourseSession::withCount('checkPoints')->find($sessionId);
        $this->totalCheckpoints = $session->check_points_count ?? 0;
    }

    public function collection()
    {
        // ดึง Enrollment และ Eager Load ข้อมูล UserInformation และ CourseAttendance
        return CourseSession::find($this->sessionId)
            ->enrollments()
            ->with(['user.information', 'attendances']) 
            ->get();
    }

    public function headings(): array
    {
        return [
            'ลำดับ',
            'ชื่อผู้ใช้',
            'ชื่อ-นามสกุล (TH)',
            'Full Name (EN)',
            'อีเมล',
            'สถานะการลงทะเบียน',
            'วันที่ลงทะเบียน',
            'การเช็คชื่อ',
            'ผลการอบรม',
            'สถานะการประเมิน',
            'สถานะการรับวุฒิบัตร',
        ];
    }

    public function map($enrollment): array
    {
        $this->rowNumber++;
        $info = $enrollment->user->information;

        // คำนวณการเช็คชื่อจากตาราง CourseAttendance (นับจำนวน row ที่เช็คสำเร็จ)
        $attendedCount = $enrollment->attendances->count();
        $attendanceSummary = "{$attendedCount} / {$this->totalCheckpoints} ครั้ง";

        // แปลงสถานะการลงทะเบียน (registration_status)
        $regStatus = match((int)$enrollment->registration_status) {
            1 => 'อนุมัติแล้ว',
            2 => 'รออนุมัติ',
            3 => 'ยกเลิก',
            default => 'ไม่ระบุ'
        };

        return [
            $this->rowNumber,
            $enrollment->username, // ตาม ERD ตาราง Enrollment มี username
            ($info->firstname ?? '-') . ' ' . ($info->lastname ?? ''),
            ($info->firstname_en ?? '-') . ' ' . ($info->lastname_en ?? ''),
            $enrollment->user->email,
            $regStatus,
            $enrollment->registration_date ? \Carbon\Carbon::parse($enrollment->registration_date)->format('d/m/Y H:i') : '-',
            $attendanceSummary,
            $enrollment->completion_status == 1 ? 'ผ่าน' : 'ไม่ผ่าน', // ตาม ERD ใช้ completion_status
            $enrollment->evaluation_status == 1 ? 'ประเมินแล้ว' : 'ยังไม่ประเมิน',
            $enrollment->certificate_status == 1 ? 'ได้รับแล้ว' : 'ยังไม่ได้รับ',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true], 
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FFD700']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ],
        ];
    }
}