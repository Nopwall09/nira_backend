<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;
    
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // 1. Buat user baru dari data form
        $user = User::create([
        'name' => $data['name'],
        'username' => $data['username'],
        'password' => $data['password'], // Password sudah di-hash oleh form
        'role' => 'student',
        ]);
        
        // 2. Tambahkan user_id ke data yang akan disimpan ke tabel students
        $data['user_id'] = $user->id;
        
        return $data;
    }
    
    
}
