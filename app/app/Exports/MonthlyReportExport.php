<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonthlyReportExport implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $title;

    public function __construct($data, $title) {
        $this->data = $data;
        $this->title = $title;
    }

    public function collection() {
        return $this->data;
    }

    public function headings(): array {
        return [
            "ชื่อหลักสูตร", 
            "จำนวนรอบที่จัด (รอบ)", 
            "ผู้สมัครรวม (คน)", 
            "ที่นั่งรวมทั้งหมด (ที่)", 
            "อัตราการเติมเต็ม (%)"
        ];
    }

    public function title(): string {
        return $this->title;
    }

    public function styles(Worksheet $sheet) {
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
}