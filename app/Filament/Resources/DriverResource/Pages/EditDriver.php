<?php

namespace App\Filament\Resources\DriverResource\Pages;

use App\Filament\Resources\DriverResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDriver extends EditRecord
{
    protected static string $resource = DriverResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ambil data user dari relasi
        $driver = $this->getRecord();
        $data['username'] = $driver->user->username ?? '';
        $data['name'] = $driver->user->name ?? '';
        $data['password'] = '';
        return $data;
    }

    protected function handleRecordUpdate($record, array $data): \Illuminate\Database\Eloquent\Model
    {
        // Validasi manual username unik (kecuali user yang sedang diedit)
        $user = $record->user;
        if (\App\Models\User::where('username', $data['username'])->where('id', '!=', $user->id)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => 'Username sudah digunakan',
            ]);
        }
        $user->username = $data['username'];
        $user->name = $data['name'];
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        $user->save();
        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
