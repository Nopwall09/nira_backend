<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DailyScanResource\Pages;
use App\Filament\Resources\DailyScanResource\Widgets\DailyScanSummaryWidget;
use App\Models\DailyScan;
use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class DailyScanResource extends Resource
{
    protected static ?string $model = DailyScan::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Scan Harian';
    protected static ?string $navigationGroup = 'Layanan Bus Ceria';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scanned_at')->label('Tanggal')->dateTime()->sortable(),
                TextColumn::make('student.user.name')->label('Nama Anak')->searchable()->sortable(),
                TextColumn::make('driver.user.name')->label('Sopir')->searchable()->sortable(),
            ])
            ->filters([
                Filter::make('scanned_at')
                    ->form([
                        DatePicker::make('date_from')->label('Dari Tanggal'),
                        DatePicker::make('date_until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn (Builder $query, $date) => $query->whereDate('scanned_at', '>=', $date),
                            )
                            ->when(
                                $data['date_until'],
                                fn (Builder $query, $date) => $query->whereDate('scanned_at', '<=', $date),
                            );
                    }),
                SelectFilter::make('student_id')
                    ->label('Nama Anak')
                    ->options(fn () => Student::all()->pluck('user.name', 'id')->toArray()),
            ])
            ->defaultSort('scanned_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDailyScans::route('/'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            DailyScanSummaryWidget::class,
        ];
    }
    protected static bool $shouldRegisterNavigation = false;
}
