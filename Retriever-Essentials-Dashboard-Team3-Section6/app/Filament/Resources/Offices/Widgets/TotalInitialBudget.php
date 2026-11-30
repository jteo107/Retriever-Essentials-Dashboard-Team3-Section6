<?php

namespace App\Filament\Resources\Offices\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Office;

class TotalInitialBudget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Initial Budget',
                '$' . number_format(Office::sum('budget'), 2)
            )
                ->description('Initial budget across all offices')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
