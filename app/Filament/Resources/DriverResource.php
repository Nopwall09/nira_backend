<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverResource\Pages;
use App\Models\Driver;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;
    
    
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationGroup = 'Users';
    
    protected static ?string $navigationLabel = 'Sopir';
    
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            \Filament\Forms\Components\TextInput::make('username')
                ->label('Username')
                ->required(),
            \Filament\Forms\Components\TextInput::make('name')
                ->label('Nama')
                ->required(),
            \Filament\Forms\Components\TextInput::make('password')
                ->label('Password')
                ->password()
                ->required(fn($livewire) => $livewire instanceof \App\Filament\Resources\DriverResource\Pages\CreateDriver)
                ->dehydrated(fn($state) => filled($state)),
        ]);
    }
    
    public static function table(Table $table): Table
    {
        return $table
        ->columns([
        TextColumn::make('user.name')->label('Name')->searchable()->sortable(),
        TextColumn::make('user.username')->label('Username')->searchable()->sortable(),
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
        'index' => Pages\ListDrivers::route('/'),
        'create' => Pages\CreateDriver::route('/create'),
        'edit' => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
    
    
}
