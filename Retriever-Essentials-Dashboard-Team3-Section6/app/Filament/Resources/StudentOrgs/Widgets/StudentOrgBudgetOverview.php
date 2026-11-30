<?php

namespace App\Filament\Resources\StudentOrgs\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\StudentOrg;

class StudentOrgBudgetOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Offices', StudentOrg::count())
                ->description('Total Student Organizations')
                ->icon('heroicon-o-building-office-2'),

            Stat::make(
                'Total Remaining Budget',
                '$' . number_format(StudentOrg::sum('remaining_budget'), 2)
            )
                ->description('Remaining budget across all Student Organizations')
                ->icon('heroicon-o-banknotes'),

            Stat::make(
                'Total Initial Budget',
                '$' . number_format(StudentOrg::sum('budget'), 2)
            )
                ->description('Initial budget across all Student Organizations')
                ->icon('heroicon-o-banknotes'),

            Stat::make(
                'Total Budget Spent',
                '$' . number_format(StudentOrg::sum('spent'), 2)
            )
                ->description('Total budget spent across all Student Organizations')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
