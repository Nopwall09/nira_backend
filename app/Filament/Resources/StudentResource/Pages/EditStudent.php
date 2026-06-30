<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudent extends EditRecord
{
    protected static string $resource = StudentResource::class;
    
    
    protected function getHeaderActions(): array
    {
        return [
        Actions\DeleteAction::make(),
        ];
    }
    
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ambil data user terkait dan isi ke form
        $student = $this->getRecord();
        $data['name'] = $student->user->name;
        $data['username'] = $student->user->username;
        
        return $data;
    }
    
    protected function afterSave(): void
    {
        // Setelah menyimpan data student, update juga data user
        $this->getRecord()->user()->update([
        'name' => $this->data['name'],
        'username' => $this->data['username'],
        ]);
    }
    
    
}
