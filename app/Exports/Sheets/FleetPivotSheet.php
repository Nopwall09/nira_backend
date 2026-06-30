<?php

namespace App\Exports\Sheets;

use App\Models\Fleet;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FleetPivotSheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    protected Builder $query;
    protected $allLogs;
    protected $fleets;
    protected $dates;
    protected $headerCount;
    
    
    public function __construct(Builder $query)
    {
        $this->query = $query;
        // Ambil data sekali saja untuk diolah
        $this->allLogs = (clone $this->query)->with('fleet')->get();
        // Ambil daftar unik armada dan tanggal
        $this->fleets = Fleet::whereIn('id', $this->allLogs->pluck('fleet_id')->unique())->get();
        $this->dates = $this->allLogs->pluck('date')->unique()->sort();
        $this->headerCount = $this->fleets->count() + 2; // Tanggal + semua armada + Total Harian
    }
    
    public function headings(): array
    {
        $header = ['Tanggal'];
        foreach ($this->fleets as $fleet) {
            $header[] = "{$fleet->fleet_name} ({$fleet->plate_number})";
        }
        $header[] = 'Total Harian';
        
        return $header;
    }
    
    public function array(): array
    {
        $dataRows = [];
        
        // Membuat baris data untuk setiap tanggal
        foreach ($this->dates as $date) {
            $row = [$date];
            $dailyTotal = 0;
            foreach ($this->fleets as $fleet) {
                $count = $this->allLogs->where('date', $date)->where('fleet_id', $fleet->id)->sum('count');
                $row[] = $count > 0 ? $count : '-';
                $dailyTotal += $count;
            }
            $row[] = $dailyTotal;
            $dataRows[] = $row;
        }
        
        // Membuat baris total di paling bawah
        $totalRow = ['TOTAL'];
        $grandTotal = 0;
        foreach ($this->fleets as $fleet) {
            $total = $this->allLogs->where('fleet_id', $fleet->id)->sum('count');
            $totalRow[] = $total > 0 ? $total : '-';
            $grandTotal += $total;
        }
        $totalRow[] = $grandTotal;
        
        $dataRows[] = $totalRow;
        
        return $dataRows;
    }
    
    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->dates->count() + 2; // data rows + header row + total row
        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($this->headerCount);
        
        // Style untuk header
        $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
        $sheet->getStyle("A1:{$lastColumn}1")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D9EAD3');
        
        // Style untuk baris total
        $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('F2F2F2');
        $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    }
    
    public function title(): string
    {
        return 'Analitik per Armada';
    }
    
    
}