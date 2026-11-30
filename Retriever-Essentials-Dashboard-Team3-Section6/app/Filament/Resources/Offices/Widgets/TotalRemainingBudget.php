<?php

namespace App\Filament\Resources\Offices\Widgets;

use App\Models\Office;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalRemainingBudget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Remaining Budget',
                '$' . number_format(Office::sum('remaining_budget'), 2)
            )
                ->description('Remaining budget across all offices')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
