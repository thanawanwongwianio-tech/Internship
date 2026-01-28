<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithTitle;

class CourseSessionReportExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $data;
    protected $title;

    public function __construct($data, $title)
    {
        $this->data = $data;
        $this->title = $title;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'รหัสรอบการอบรม',
            'ชื่อหลักสูตร (ภาษาไทย)',
            'ชื่อหลักสูตร (ภาษาอังกฤษ)',
            'วิทยากร',
            'สถานที่จัดอบรม',
            'วันที่เริ่มต้น',
            'วันที่สิ้นสุด',
            'จำนวนที่นั่งทั้งหมด (ที่)',
            'จำนวนผู้สมัคร (คน)',
            'อัตราการเติมเต็ม (%)',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFEB3B'] // สีเหลืองสดใส
                ]
            ],
        ];
    }

    public function title(): string
    {
        return $this->title;
    }
}