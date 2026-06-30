<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FleetResource\Pages;
use App\Models\Fleet;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FleetResource extends Resource
{
    protected static ?string $model = Fleet::class;
    
    
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    
    // PERBAIKAN DI SINI: Menambahkan Label dan Grup Navigasi
    protected static ?string $navigationLabel = 'Armada';
    
    protected static ?string $navigationGroup = 'Manajemen Bus';
    
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
        TextInput::make('plate_number')->required(),
        TextInput::make('fleet_name')->required(),
        Select::make('type')
        ->options([
        'Ceria' => 'Ceria',
        'Satria' => 'Satria',
        'Cadangan' => 'Cadangan',
        ])
        ->required(),
        ]);
    }
    
    public static function table(Table $table): Table
    {
        return $table
        ->columns([
        TextColumn::make('plate_number')->searchable(),
        TextColumn::make('fleet_name')->searchable(),
        TextColumn::make('type')->searchable(),
        ])
        ->filters([
        //
        ])
        ->actions([
        \Filament\Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
        \Filament\Tables\Actions\BulkActionGroup::make([
        \Filament\Tables\Actions\DeleteBulkAction::make(),
        ]),
        ]);
    }
    
    public static function getRelations(): array
    {
        return [
        //
        ];
    }
    
    public static function getPages(): array
    {
        return [
        'index' => Pages\ListFleets::route('/'),
        'create' => Pages\CreateFleet::route('/create'),
        'edit' => Pages\EditFleet::route('/{record}/edit'),
        ];
    }
    
    
}
