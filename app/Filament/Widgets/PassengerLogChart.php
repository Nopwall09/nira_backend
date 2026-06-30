<?php

namespace App\Filament\Widgets;

use App\Models\PassengerLog;
use App\Models\School;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;

class PassengerLogChart extends ChartWidget
{
    protected static ?string $heading = 'Penumpang Bus Satria';
    public ?string $filter = 'week';
    public ?string $serviceType = 'all';
    public ?string $schoolId = 'all';
    protected int | string | array $columnSpan = 'full';
    
    
    // Tambahkan palet warna di sini
    private array $colors = [
    '#FF6384', '#FF9F40', '#FFCD56', '#4BC0C0', '#36A2EB',
    '#9966FF', '#C9CBCF', '#FF6384', '#f80ad9ff', '#56ff9cff'
    ];
    
    protected function getFilters(): array
    {
        return [
            'week' => 'Minggu Ini',
            'month' => 'Bulan Ini',
            'year' => 'Tahun Ini',
        ];
    }

    public function getFormSchema(): array
    {
        $schoolOptions = School::all()->pluck('name', 'id')->toArray();
        $schoolOptions = ['all' => 'Semua Sekolah'] + $schoolOptions;
        return [
            \Filament\Forms\Components\Select::make('serviceType')
                ->label('Layanan')
                ->options([
                    'all' => 'Semua Layanan',
                    'general' => 'Layanan Umum',
                    'student' => 'Layanan Sekolah',
                ])
                ->default('all'),
            \Filament\Forms\Components\Select::make('schoolId')
                ->label('Sekolah')
                ->options($schoolOptions)
                ->default('all')
                ->visible(fn($get) => $get('serviceType') === 'student'),
        ];
    }
    
    protected function getData(): array
    {
        $filter = $this->filter ?? 'week';
        $serviceType = $this->serviceType ?? 'all';
        $schoolId = $this->schoolId ?? 'all';
        $now = now();
        $datasets = [];
        $labels = [];

        // label logic
        if ($filter === 'week') {
            $start = $now->copy()->startOfWeek();
            $end = $now->copy()->endOfWeek();
            $labels = collect(range(0, 6))->map(fn($i) => $start->copy()->addDays($i)->toDateString());
        } elseif ($filter === 'month') {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
            $labels = collect(range(1, $start->daysInMonth))->map(fn($i) => $start->copy()->day($i)->toDateString());
        } elseif ($filter === 'year') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();
            $labels = collect(range(1, 12))->map(fn($i) => now()->copy()->month($i)->format('Y-m'));
        }

        // dataset logic
        if ($serviceType === 'all') {
            // General
            $generalData = Trend::query(PassengerLog::query()->where('type', 'general'))
                ->dateColumn('date')
                ->between(start: $start, end: $end)
                ->{($filter === 'year') ? 'perMonth' : 'perDay'}()
                ->sum('count');
            $datasets[] = [
                'label' => 'Penumpang Umum',
                'data' => $labels->map(fn($date) => $generalData->firstWhere('date', $date)?->aggregate ?? 0),
                'backgroundColor' => '#36A2EB',
                'borderColor' => '#9BD0F5',
                'borderWidth' => 2,
                'barPercentage' => 0.8,
                'categoryPercentage' => 0.8,
            ];
            // Semua sekolah
            $schools = School::all();
            foreach ($schools as $index => $school) {
                $schoolData = Trend::query(PassengerLog::query()->where('school_id', $school->id))
                    ->dateColumn('date')
                    ->between(start: $start, end: $end)
                    ->{($filter === 'year') ? 'perMonth' : 'perDay'}()
                    ->sum('count');
                $datasets[] = [
                    'label' => $school->name,
                    'data' => $labels->map(fn($date) => $schoolData->firstWhere('date', $date)?->aggregate ?? 0),
                    'backgroundColor' => $this->colors[$index % count($this->colors)],
                    'borderWidth' => 2,
                    'barPercentage' => 0.8,
                    'categoryPercentage' => 0.8,
                ];
            }
        } elseif ($serviceType === 'general') {
            $generalData = Trend::query(PassengerLog::query()->where('type', 'general'))
                ->dateColumn('date')
                ->between(start: $start, end: $end)
                ->{($filter === 'year') ? 'perMonth' : 'perDay'}()
                ->sum('count');
            $datasets[] = [
                'label' => 'Penumpang Umum',
                'data' => $labels->map(fn($date) => $generalData->firstWhere('date', $date)?->aggregate ?? 0),
                'backgroundColor' => '#36A2EB',
                'borderColor' => '#9BD0F5',
                'borderWidth' => 2,
                'barPercentage' => 0.8,
                'categoryPercentage' => 0.8,
            ];
        } elseif ($serviceType === 'student') {
            if ($schoolId === 'all') {
                $schools = School::all();
                foreach ($schools as $index => $school) {
                    $schoolData = Trend::query(PassengerLog::query()->where('school_id', $school->id))
                        ->dateColumn('date')
                        ->between(start: $start, end: $end)
                        ->{($filter === 'year') ? 'perMonth' : 'perDay'}()
                        ->sum('count');
                    $datasets[] = [
                        'label' => $school->name,
                        'data' => $labels->map(fn($date) => $schoolData->firstWhere('date', $date)?->aggregate ?? 0),
                        'backgroundColor' => $this->colors[$index % count($this->colors)],
                        'borderWidth' => 2,
                        'barPercentage' => 0.8,
                        'categoryPercentage' => 0.8,
                    ];
                }
            } else {
                $school = School::find($schoolId);
                if ($school) {
                    $schoolData = Trend::query(PassengerLog::query()->where('school_id', $school->id))
                        ->dateColumn('date')
                        ->between(start: $start, end: $end)
                        ->{($filter === 'year') ? 'perMonth' : 'perDay'}()
                        ->sum('count');
                    $datasets[] = [
                        'label' => $school->name,
                        'data' => $labels->map(fn($date) => $schoolData->firstWhere('date', $date)?->aggregate ?? 0),
                        'backgroundColor' => $this->colors[0],
                        'borderWidth' => 2,
                        'barPercentage' => 0.8,
                        'categoryPercentage' => 0.8,
                    ];
                }
            }
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
            'options' => [
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'ticks' => [
                            'stepSize' => 1,
                            'padding' => 10,
                        ],
                        'grid' => [
                            'color' => '#e0e0e0',
                        ],
                    ],
                    'x' => [
                        'grid' => [
                            'color' => '#e0e0e0',
                        ],
                    ],
                ],
                'plugins' => [
                    'legend' => [
                        'labels' => [
                            'font' => [
                                'size' => 14,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
            
            protected function getType(): string
            {
                return 'bar';
            }
            
            
        }