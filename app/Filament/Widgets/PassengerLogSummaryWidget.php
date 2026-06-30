<?php
namespace App\Filament\Widgets;

use App\Models\PassengerLog;
use Filament\Widgets\Widget;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Illuminate\Support\Carbon;

class PassengerLogSummaryWidget extends Widget implements HasForms
{
    protected static string $view = 'filament.widgets.passenger-log-summary-widget';
    protected int|string|array $columnSpan = 'full';

    use InteractsWithForms;

    public ?string $filter = 'week';
    public int $generalCount = 0;
    public int $studentCount = 0;
    public int $totalCount = 0;
    public int $studentDepartCount = 0;
    public int $studentReturnCount = 0;

    public function mount(): void
    {
        $this->form->fill([
            'filter' => 'today',
        ]);
        $this->loadCounts();
    }

    public function updatedFilter($value): void
    {
        $this->filter = $value;
        $this->loadCounts();
    }

    protected function getFormSchema(): array
    {
        return [
            Grid::make(1)->schema([
                Select::make('filter')
                    ->label(false)
                    ->options([
                        'today' => 'Hari Ini',
                        'week' => 'Minggu Ini',
                        'month' => 'Bulan Ini',
                        'year' => 'Tahun Ini',
                    ])
                    ->default('today')
                    ->reactive()
                    ->afterStateUpdated(fn ($state) => $this->updatedFilter($state)),
            ]),
        ];
    }

    protected function loadCounts(): void
    {
        $state = $this->form->getState();
        $filter = $state['filter'] ?? 'week';
        $query = PassengerLog::query();
        $now = now();
        if ($filter === 'week') {
            $query->whereBetween('date', [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek(),
            ]);
        } elseif ($filter === 'month') {
            $query->whereMonth('date', $now->month)->whereYear('date', $now->year);
        } elseif ($filter === 'year') {
            $query->whereYear('date', $now->year);
        } elseif ($filter === 'today') {
            $query->whereDate('date', $now->toDateString());
        }
    $this->generalCount = (clone $query)->where('type', 'general')->sum('count');
    $this->studentDepartCount = (clone $query)->where('type', 'student')->where('school_mode', 'depart')->sum('count');
    $this->studentReturnCount = (clone $query)->where('type', 'student')->where('school_mode', 'return')->sum('count');
    $this->studentCount = $this->studentDepartCount + $this->studentReturnCount;
    $this->totalCount = $this->generalCount + $this->studentCount;
    }
}
