<?php

namespace App\Filament\Widgets;

use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ServiceStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 8;

    protected ?string $heading = 'Services';

    protected function getStats(): array
    {
        // Entries with the same name are periods of one service, so count services by name.
        $serviceCount = Service::distinct()->count('name');
        $studentsServed = (int) Service::sum('students_served');
        $operatingCost = (float) Service::sum('operating_cost');

        $money = fn (float $amount): string => '$'.number_format($amount, 2);

        return [
            Stat::make('Services Offered', $serviceCount)
                ->description(count(Service::CATEGORIES).' categories')
                ->icon('heroicon-o-gift'),

            Stat::make('Students Served', number_format($studentsServed))
                ->description('Across all services')
                ->icon('heroicon-o-hand-raised'),

            Stat::make('Total Operating Cost', $money($operatingCost))
                ->description('Across all services')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Avg. Cost per Student', $studentsServed > 0 ? $money($operatingCost / $studentsServed) : '—')
                ->description('Total cost ÷ students served')
                ->icon('heroicon-o-calculator'),
        ];
    }
}
