<?php

namespace App\Filament\Resources\PassengerLogResource\Widgets;

use App\Models\PassengerLog;
use Filament\Widgets\BarChartWidget;
use Illuminate\Support\Carbon;

class PassengerLogChartWidget extends BarChartWidget
{
    protected static ?string $heading = 'Penumpang Bus Satria';
    public ?string $filter = 'week';

    protected function getFilters(): array
    {
        return [
            'week' => 'Minggu Ini',
            'month' => 'Bulan Ini',
            'year' => 'Tahun Ini',
        ];
    }

    protected function getData(): array
    {
        $filter = $this->filter ?? 'week';
        $query = PassengerLog::query();
        $now = now();
        $labels = [];
        $data = [];

        $shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $fullMonths = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        if ($filter === 'week') {
            for ($i = 6; $i >= 0; $i--) {
                $date = $now->copy()->subDays($i)->toDateString();
                $labels[] = $date;
                $data[] = $query->whereDate('date', $date)->count();
            }
        } elseif ($filter === 'month') {
            for ($i = 0; $i < $now->daysInMonth; $i++) {
                $date = $now->copy()->startOfMonth()->addDays($i);
                $labels[] = $date->format('d') . ' ' . $shortMonths[$date->month - 1];
                $data[] = $query->whereDate('date', $date->toDateString())->count();
            }
        } elseif ($filter === 'year') {
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = $fullMonths[$i - 1];
                $data[] = $query->whereYear('date', $now->year)->whereMonth('date', $i)->count();
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Penumpang',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // pastikan bar chart
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y', // horizontal bar
            'aspectRatio' => 3, // memanjang
        ];
    }
}
