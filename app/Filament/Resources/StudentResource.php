<?php

namespace App\Filament\Resources;

use App\Filament\Actions\PrintQrCodeAction;
use App\Filament\Resources\StudentResource\Pages;
use App\Models\Student;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Dotswan\MapPicker\Fields\Map;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;
    
    
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $navigationGroup = 'Users';
    
    protected static ?string $navigationLabel = 'Siswa';

    protected static bool $shouldRegisterNavigation = false;
    
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
        Section::make('User Account Details')
        ->description('Informasi login untuk orang tua siswa.')
        ->schema([
        TextInput::make('name')->required()->maxLength(255),
        TextInput::make('username')->required()->unique(table: User::class, column: 'username', ignoreRecord: true)->maxLength(255),
        TextInput::make('password')
        ->password()
        ->required(fn (string $context): bool => $context === 'create')
        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
        ->dehydrated(fn ($state) => filled($state))
        ->maxLength(255),
        ])->columns(2),
        
        Section::make('Student Profile')
        ->schema([
        TextInput::make('nis')->label('NIS')->required()->unique(ignoreRecord: true),
        ]),
        
        Section::make('Pickup Location')
        ->schema([
        Map::make('location')
        ->label('Pilih Lokasi Jemput')
        ->defaultLocation(latitude: -7.8202, longitude: 112.0120) // Kediri
        ->clickable(true)
        ->afterStateUpdated(function ($state, callable $set) {
            $set('pickup_lat', $state['lat']);
            $set('pickup_long', $state['lng']);
            })
            ->afterStateHydrated(function ($state, $record, callable $set) {
                if ($record && $record->pickup_lat && $record->pickup_long) {
                    $set('location', ['lat' => $record->pickup_lat, 'lng' => $record->pickup_long]);
                }
                })->columnSpanFull(),
                TextInput::make('pickup_address'),
                TextInput::make('pickup_lat')
                ->label('Latitude')
                ->numeric()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $set('location', ['lat' => $state, 'lng' => $get('pickup_long')]); // Diperbaiki
                    }),
                    TextInput::make('pickup_long') // Diperbaiki
                    ->label('Longitude')
                    ->numeric()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $set('location', ['lat' => $get('pickup_lat'), 'lng' => $state]);
                        }),
                        ])->columns(2),
                        ]);
                    }
                    
                    public static function table(Table $table): Table
                    {
                        return $table
                        ->columns([
                        TextColumn::make('user.name')->label('Name')->searchable()->sortable()->placeholder('N/A'),
                        TextColumn::make('nis')->label('NIS')->searchable()->placeholder('N/A'),
                        TextColumn::make('pickup_address')->searchable()->placeholder('N/A'),
                        ])
                        ->actions([
                        EditAction::make(),
                        PrintQrCodeAction::make(),
                        ])
                        ->bulkActions([
                        \Filament\Tables\Actions\BulkActionGroup::make([
                        \Filament\Tables\Actions\DeleteBulkAction::make(),
                        ]),
                        ]);
                    }
                    
                    public static function getRelations(): array
                    {
                        return [];
                    }
                    
                    public static function getPages(): array
                    {
                        return [
                        'index' => Pages\ListStudents::route('/'),
                        'create' => Pages\CreateStudent::route('/create'),
                        'edit' => Pages\EditStudent::route('/{record}/edit'),
                        ];
                    }
                    
                    
                }
