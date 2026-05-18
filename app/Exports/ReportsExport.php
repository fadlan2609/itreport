<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Report::orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No Laporan',
            'Hari',
            'Tanggal',
            'Rincian Pekerjaan',
            'Permasalahan',
            'Bagian',
            'Status',
            'Keterangan'
        ];
    }

    public function map($report): array
    {
        return [
            $report->report_no,
            $report->day,
            $report->date,
            $report->work_description,
            $report->problem,
            $report->department,
            $report->status,
            $report->note ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1e3c72']], 'font' => ['color' => ['rgb' => 'FFFFFF']]],
        ];
    }
}