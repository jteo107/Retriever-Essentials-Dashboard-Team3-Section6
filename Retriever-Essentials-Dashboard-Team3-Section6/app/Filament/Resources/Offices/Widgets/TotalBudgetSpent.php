<?php

namespace App\Filament\Resources\Offices\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Office;

class TotalBudgetSpent extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Budget Spent',
                '$' . number_format(Office::sum('spent'), 2)
            )
                ->description('Total Budget Spent across all offices')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
