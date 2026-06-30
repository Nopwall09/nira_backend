<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\PassengerClusterWidget;
use App\Filament\Widgets\PassengerLogChart;

class Dashboard extends BaseDashboard
{
    protected function getHeaderWidgets(): array
{
    return [
        PassengerClusterWidget::class,
        PassengerLogChart::class,
        ];
    }
}
