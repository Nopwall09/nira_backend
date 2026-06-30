<?php

namespace App\Exports\Sheets;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OverallSummarySheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    protected Builder $query;
    protected string $startDate;
    protected string $endDate;
    
    
    public function __construct(Builder $query)
    {
    $this->query = $query;
    $dates = (clone $query)->get()->pluck('date')->unique()->sort();
    $this->startDate = $dates->isNotEmpty() ? $dates->first() : '-';
    $this->endDate = $dates->isNotEmpty() ? $dates->last() : '-';
    }
    
    public function array(): array
    {
        $allLogs = (clone $this->query)->get();
        
        $totalGeneral = $allLogs->where('type', 'general')->sum('count');
        $totalStudent = $allLogs->where('type', 'student')->sum('count');
        $grandTotal = $totalGeneral + $totalStudent;
        
        return [
        ['Total Penumpang Umum', $totalGeneral],
        ['Total Penumpang Sekolah', $totalStudent],
        ['Total Keseluruhan', $grandTotal],
        ];
    }
    
    public function headings(): array
    {
        return [
        ['LAPORAN ANALITIK PENUMPANG'],
        ['Periode Data:', $this->startDate . ' - ' . $this->endDate],
        [], // Baris kosong
        ['RINGKASAN KESELURUHAN'],
        ['Deskripsi', 'Jumlah Penumpang'],
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:B1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A2:B2')->getFont()->setBold(true);
        $sheet->getStyle('A4')->getFont()->setBold(true);
        $sheet->getStyle('A5:B5')->getFont()->setBold(true);
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->getStyle('B7')->getFont()->setBold(true);
    }
    
    public function title(): string
    {
        return 'Ringkasan Utama';
    }
    
    
}