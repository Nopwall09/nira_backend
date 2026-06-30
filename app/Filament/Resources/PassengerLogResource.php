<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PassengerLogResource\Pages;
use App\Filament\Resources\PassengerLogResource\Widgets\PassengerLogChartWidget;
use App\Models\PassengerLog;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class PassengerLogResource extends Resource
{
    protected static ?string $model = PassengerLog::class;
    
    
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    
    protected static ?string $navigationLabel = 'Riwayat Penumpang';
    
    protected static ?string $navigationGroup = 'Layanan Bus Satria';
    
    public static function canCreate(): bool
    {
        return false;
    }
    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')->label('Tanggal')->formatStateUsing(fn($state) => date('d-m-Y', strtotime($state)))->sortable(),
                TextColumn::make('type')->label('Tipe Penumpang')->badge()->sortable(),
                TextColumn::make('school_mode')
                    ->label('Mode Sekolah')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing((fn($state) => $state === 'depart' ? 'Berangkat' : ($state === 'return' ? 'Pulang' : $state))),
                TextColumn::make('school.name')->label('Sekolah')->placeholder('N/A')->sortable(),
                TextColumn::make('driver.user.name')->label('Sopir')->searchable()->sortable(),
                TextColumn::make('fleet.fleet_name')->label('Armada')->searchable()->sortable(),
                TextColumn::make('count')->label('Jumlah')->sortable(),
                TextColumn::make('location_name')->label('Lokasi')->searchable(),
            ])
            ->filters([
                SelectFilter::make('fleet')
                    ->relationship('fleet', 'fleet_name')
                    ->label('Filter Armada'),
                SelectFilter::make('school')
                    ->relationship('school', 'name')
                    ->label('Filter Sekolah'),
                SelectFilter::make('type')
                    ->options([
                        'general' => 'Umum',
                        'student' => 'Sekolah',
                    ])
                    ->label('Filter Jenis'),
                SelectFilter::make('school_mode')
                    ->options([
                        'depart' => 'Berangkat',
                        'return' => 'Pulang',
                    ])
                    ->label('Filter Mode Sekolah'),
                Filter::make('date')
                    ->form([
                        DatePicker::make('created_from')->label('Dari Tanggal'),
                        DatePicker::make('created_until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                            );
                    }),
            ])
            ->defaultSort('date', 'desc');
        }
        
        public static function getRelations(): array
        {
            return [];
        }
        
        public static function getPages(): array
        {
            return [
            'index' => Pages\ManagePassengerLogs::route('/'),
            ];
        }
        
        public static function getWidgets(): array
        {
            return [
            PassengerLogChartWidget::class,
            ];
        }
        
        
    }