<?php

namespace App\Filament\Resources\DailyScanResource\Pages;

use App\Filament\Resources\DailyScanResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDailyScans extends ManageRecords
{
    protected static string $resource = DailyScanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action
        ];
    }
}
