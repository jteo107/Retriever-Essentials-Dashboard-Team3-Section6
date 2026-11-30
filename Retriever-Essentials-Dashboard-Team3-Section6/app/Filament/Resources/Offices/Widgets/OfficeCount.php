<?php

namespace App\Filament\Resources\Offices\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Office;

class OfficeCount extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Offices', Office::count())
            ->description('Total Offices')
            ->icon('heroicon-o-user-group'),
        ];
    }
}
