<?php

namespace App\Filament\Widgets;

use App\Models\PassengerLog;
use Carbon\Carbon;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;

// Diubah: Nama kelas
class PassengerClusterWidget extends Widget implements HasForms
{
    use InteractsWithForms;

    // Diubah: Path ke file view baru
    protected static string $view = 'filament.widgets.passenger-cluster-widget';

    protected int | string | array $columnSpan = 'full';

    public ?string $filter = 'week';
    public ?string $typeFilter = 'all';

    // Diubah: Nama variabel data
    public array $clusterData = [];

    public function mount(): void
    {
        $this->form->fill([
            'filter' => $this->filter,
            'typeFilter' => $this->typeFilter,
        ]);
        $this->loadClusterData(); // Diubah: Nama fungsi
    }

    protected function getFormSchema(): array
    {
        return [
            Grid::make(2)->schema([
                Select::make('filter')
                    ->label(false)
                    ->options([
                        'week' => 'Minggu ini',
                        'month' => 'Bulan ini',
                        'year' => 'Tahun ini',
                    ])
                    ->default('week')
                    ->reactive()
                    ->afterStateUpdated(fn () => $this->loadClusterData()), // Diubah: Nama fungsi

                Select::make('typeFilter')
                    ->label(false)
                    ->options([
                        'all' => 'Semua Tipe',
                        'general' => 'Layanan Umum',
                        'student' => 'Layanan Sekolah',
                    ])
                    ->default('all')
                    ->reactive()
                    ->afterStateUpdated(fn () => $this->loadClusterData()), // Diubah: Nama fungsi
            ]),
        ];
    }

    // Diubah: Nama fungsi
    public function loadClusterData(): void
    {
        $state = $this->form->getState();
        $filter = $state['filter'] ?? 'week';
        $typeFilter = $state['typeFilter'] ?? 'all';

        $data = PassengerLog::query()
            ->select('location_lat', 'location_long', 'count')
            ->whereNotNull(['location_lat', 'location_long'])
            ->when($filter, function (Builder $query, string $value) {
                if ($value === 'week') {
                    $query->whereBetween('date', [now()->startOfWeek(Carbon::MONDAY), now()->endOfWeek(Carbon::SUNDAY)]);
                } elseif ($value === 'month') {
                    $query->whereYear('date', now()->year)->whereMonth('date', now()->month);
                } elseif ($value === 'year') {
                    $query->whereYear('date', now()->year);
                }
            })
            ->when($typeFilter !== 'all', function (Builder $query) use ($typeFilter) {
                $query->where('type', $typeFilter);
            })
            ->get();

        // Diubah: Nama variabel data
        $this->clusterData = $data->map(function ($item) {
            return [$item->location_lat, $item->location_long, $item->count];
        })->toArray();
    }
    
    protected function getHeading(): string
    {
        return '';
    }
}