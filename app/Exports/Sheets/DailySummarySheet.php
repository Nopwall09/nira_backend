<?php

namespace App\Exports\Sheets;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailySummarySheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    protected Builder $query;
    protected $allLogs;
    protected $dates;
    
    
    public function __construct(Builder $query)
    {
        $this->query = $query;
        $this->allLogs = (clone $this->query)->get();
        $this->dates = $this->allLogs->pluck('date')->unique()->sort();
    }
    
    public function headings(): array
    {
        return [
            'Tanggal',
            'Penumpang Umum',
            'Penumpang Sekolah (Berangkat)',
            'Penumpang Sekolah (Pulang)',
            'Total Harian Keseluruhan',
        ];
    }
    
        public function styles(Worksheet $sheet)
        {
            $lastRow = $this->dates->count() + 2; // data rows + header row + total row
            $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(5);
            // Style untuk header
            $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
            $sheet->getStyle("A1:{$lastColumn}1")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2CC');
            // Style untuk baris total
            $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('F2F2F2');
            $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }

        public function title(): string
        {
            return 'Ringkasan Harian';
        }
    
    public function array(): array
    {
        $dataRows = [];

        // Membuat baris data untuk setiap tanggal
        foreach ($this->dates as $date) {
            $dailyLogs = $this->allLogs->where('date', $date);
            $generalTotal = $dailyLogs->where('type', 'general')->sum('count');
            $studentDepart = $dailyLogs->where('type', 'student')->where('school_mode', 'depart')->sum('count');
            $studentReturn = $dailyLogs->where('type', 'student')->where('school_mode', 'return')->sum('count');
            $dailyTotal = $generalTotal + $studentDepart + $studentReturn;

            $dataRows[] = [
                $date,
                $generalTotal > 0 ? $generalTotal : '-',
                $studentDepart > 0 ? $studentDepart : '-',
                $studentReturn > 0 ? $studentReturn : '-',
                $dailyTotal,
            ];
        }

        // Membuat baris total di paling bawah
        $grandTotalGeneral = $this->allLogs->where('type', 'general')->sum('count');
        $grandTotalDepart = $this->allLogs->where('type', 'student')->where('school_mode', 'depart')->sum('count');
        $grandTotalReturn = $this->allLogs->where('type', 'student')->where('school_mode', 'return')->sum('count');
        $grandTotal = $grandTotalGeneral + $grandTotalDepart + $grandTotalReturn;

        $totalRow = [
            'TOTAL',
            $grandTotalGeneral,
            $grandTotalDepart,
            $grandTotalReturn,
            $grandTotal,
        ];
        $dataRows[] = $totalRow;

        return $dataRows;
    }
}