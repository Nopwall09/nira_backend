<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RouteResource\Pages;
use App\Models\Driver;
use App\Models\Fleet;
use App\Models\Route;
use App\Models\Student;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RouteResource extends Resource
{
    protected static ?string $model = Route::class;
    
    
    
    protected static ?string $navigationLabel = 'Ploting Rute';
    
    protected static ?string $navigationGroup = 'Layanan Bus Ceria';
    
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static bool $shouldRegisterNavigation = false;
    
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
        Select::make('driver_id')
        ->label('Driver')
        ->options(Driver::with('user')->get()->pluck('user.name', 'id'))
        ->searchable()
        ->required(),
        Select::make('fleet_id')
        ->label('Fleet')
        ->options(Fleet::all()->pluck('fleet_name', 'id'))
        ->searchable()
        ->required(),
        Select::make('student_id')
        ->label('Student')
        ->options(Student::with('user')->get()->pluck('user.name', 'id'))
        ->searchable()
        ->required(),
        ]);
    }
    
    public static function table(Table $table): Table
    {
        return $table
        ->columns([
        TextColumn::make('driver.user.name')->label('Driver')->searchable()->sortable(),
        TextColumn::make('fleet.fleet_name')->label('Fleet')->searchable()->sortable(),
        TextColumn::make('student.user.name')->label('Student')->searchable()->sortable(),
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
        'index' => Pages\ListRoutes::route('/'),
        'create' => Pages\CreateRoute::route('/create'),
        'edit' => Pages\EditRoute::route('/{record}/edit'),
        ];
    }
    
    
}
