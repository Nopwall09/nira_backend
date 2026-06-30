<?php

namespace App\Filament\Resources\DriverResource\Pages;

use App\Filament\Resources\DriverResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDriver extends CreateRecord
{
    protected static string $resource = DriverResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        // Validasi manual username unik
        if (\App\Models\User::where('username', $data['username'])->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => 'Username sudah digunakan',
            ]);
        }

        // Buat user baru
        $user = \App\Models\User::create([
            'username' => $data['username'],
            'name' => $data['name'],
            'password' => bcrypt($data['password']),
            'role' => 'driver',
        ]);

        // Buat driver dengan user_id
        return \App\Models\Driver::create([
            'user_id' => $user->id,
        ]);
    }
}
