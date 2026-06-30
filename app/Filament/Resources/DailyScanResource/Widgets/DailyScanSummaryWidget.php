<?php

namespace App\Filament\Resources\DailyScanResource\Widgets;

use App\Models\DailyScan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Facades\DB;

class DailyScanSummaryWidget extends BaseWidget
{
    protected function getCards(): array
    {
        $today = now()->toDateString();
        $countToday = DailyScan::whereDate('scanned_at', $today)->count();
        $countAll = DailyScan::count();
        $uniqueStudentsToday = DailyScan::whereDate('scanned_at', $today)->distinct('student_id')->count('student_id');

        return [
            Card::make('Scan Hari Ini', $countToday),
            Card::make('Total Scan', $countAll),
            Card::make('Anak Unik Hari Ini', $uniqueStudentsToday),
        ];
    }
}
