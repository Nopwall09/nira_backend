<?php

namespace App\Exports;

use App\Exports\Sheets\DailySummarySheet;
use App\Exports\Sheets\FleetPivotSheet;
use App\Exports\Sheets\OverallSummarySheet;
use App\Exports\Sheets\SchoolPivotSheet;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PassengerLogSummaryExport implements WithMultipleSheets
{
    use Exportable;
    
    
    protected Builder $query;
    
    public function __construct(Builder $query)
    {
        $this->query = $query;
    }
    
    /**
    * @return array
    */
    public function sheets(): array
    {
        // Setiap instance dari kelas sheet akan menjadi satu sheet di file Excel
        // Urutan di sini menentukan urutan sheet di file Excel
        return [
        new OverallSummarySheet($this->query),
        new DailySummarySheet($this->query),
        new FleetPivotSheet($this->query),
        new SchoolPivotSheet($this->query),
        ];
    }
    
    
}