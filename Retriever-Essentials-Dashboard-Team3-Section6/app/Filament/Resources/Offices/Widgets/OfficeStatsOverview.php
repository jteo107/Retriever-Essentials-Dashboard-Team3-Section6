<?php

namespace App\Filament\Resources\Offices\Widgets;

use App\Models\Office;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OfficeStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Offices', Office::count())
                ->description('Total Offices')
                ->icon('heroicon-o-building-office-2'),

            Stat::make(
                'Total Remaining Budget',
                '$' . number_format(Office::sum('remaining_budget'), 2)
            )
                ->description('Remaining budget across all offices')
                ->icon('heroicon-o-banknotes'),

            Stat::make(
                'Total Initial Budget',
                '$' . number_format(Office::sum('budget'), 2)
            )
                ->description('Initial budget across all offices')
                ->icon('heroicon-o-banknotes'),

            Stat::make(
                'Total Budget Spent',
                '$' . number_format(Office::sum('spent'), 2)
            )
                ->description('Total budget spent across all offices')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
