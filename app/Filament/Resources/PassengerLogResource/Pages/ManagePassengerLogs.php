<?php

namespace App\Filament\Resources\PassengerLogResource\Pages;

use App\Filament\Resources\PassengerLogResource;
use App\Exports\PassengerLogSummaryExport;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel; // Menggunakan library Excel secara langsung

class ManagePassengerLogs extends ListRecords
{
    protected static string $resource = PassengerLogResource::class;
    
    
    protected function getHeaderActions(): array
    {
        return [
        Actions\Action::make('export_summary_xlsx')
        ->label('Download Laporan Excel')
        ->action(function () {
            // Mengambil query yang sudah difilter oleh pengguna di tabel
            $query = $this->getFilteredTableQuery();
            
            // Nama file yang akan di-download
            $fileName = 'Laporan_Ringkasan_Penumpang_' . date('Y-m-d') . '.xlsx';
            
            // Menggunakan Maatwebsite/Excel untuk membuat dan men-download file
            // dari kelas Exporter kustom kita (yang menggunakan Blade view)
            return Excel::download(new PassengerLogSummaryExport($query), $fileName);
            })
            ];
        }
        
        
    }