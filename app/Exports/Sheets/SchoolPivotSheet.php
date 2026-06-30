<?php

namespace App\Exports\Sheets;

use App\Models\School;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SchoolPivotSheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    protected Builder $query;
    protected $studentLogs;
    protected $schools;
    protected $dates;
    protected $headerCount;
    
    
    public function __construct(Builder $query)
    {
        $this->query = $query;
        // Ambil data sekali saja untuk diolah, khusus siswa
        $this->studentLogs = (clone $this->query)->where('type', 'student')->with('school')->get();
        // Ambil daftar unik sekolah dan tanggal
        $this->schools = School::whereIn('id', $this->studentLogs->pluck('school_id')->unique())->get();
        $this->dates = $this->studentLogs->pluck('date')->unique()->sort();
        $this->headerCount = $this->schools->count() + 2; // Tanggal + semua sekolah + Total Harian
    }
    
    public function headings(): array
    {
        $header = ['Tanggal'];
        foreach ($this->schools as $school) {
            $header[] = "{$school->name} (Berangkat)";
            $header[] = "{$school->name} (Pulang)";
        }
        $header[] = 'Total Harian (Sekolah)';

        return $header;
    }
    
    public function array(): array
    {
        // Jangan proses jika tidak ada data sekolah
        if ($this->schools->isEmpty()) {
            return [['Tidak ada data penumpang sekolah untuk periode ini.']];
        }
        
        $dataRows = [];
        
        // Membuat baris data untuk setiap tanggal
        foreach ($this->dates as $date) {
            $row = [$date];
            $dailyTotal = 0;
            foreach ($this->schools as $school) {
                $depart = $this->studentLogs->where('date', $date)->where('school_id', $school->id)->where('school_mode', 'depart')->sum('count');
                $return = $this->studentLogs->where('date', $date)->where('school_id', $school->id)->where('school_mode', 'return')->sum('count');
                $row[] = $depart > 0 ? $depart : '-';
                $row[] = $return > 0 ? $return : '-';
                $dailyTotal += $depart + $return;
            }
            $row[] = $dailyTotal;
            $dataRows[] = $row;
        }

        // Membuat baris total di paling bawah
        $totalRow = ['TOTAL'];
        $grandTotal = 0;
        foreach ($this->schools as $school) {
            $depart = $this->studentLogs->where('school_id', $school->id)->where('school_mode', 'depart')->sum('count');
            $return = $this->studentLogs->where('school_id', $school->id)->where('school_mode', 'return')->sum('count');
            $totalRow[] = $depart > 0 ? $depart : '-';
            $totalRow[] = $return > 0 ? $return : '-';
            $grandTotal += $depart + $return;
        }
        $totalRow[] = $grandTotal;

        $dataRows[] = $totalRow;

        return $dataRows;
    }
    
    public function styles(Worksheet $sheet)
    {
    $lastRow = $this->dates->count() + 2;
    // headerCount = jumlah sekolah * 2 + 2 (tanggal + total harian)
    $lastColumnIndex = $this->schools->count() * 2 + 2;
    $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColumnIndex);

    // Style untuk header (warna hijau muda sampai kolom terakhir)
    $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
    $sheet->getStyle("A1:{$lastColumn}1")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D9EAD3'); // hijau muda

    // Style untuk baris total
    $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getFont()->setBold(true);
    $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('F2F2F2');
    $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
    $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
    }
    
    public function title(): string
    {
        return 'Analitik per Sekolah';
    }
    
    
}