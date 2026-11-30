<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\Service;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Sits to the right of TotalStudentsWidget: how many times students have attended an event or
 * used a service. Events and services only store totals (attendance / students_served), not which
 * students, so this counts visits rather than unique students.
 */
class StudentImpactWidget extends StatsOverviewWidget
{
    protected static ?int $sort = -2;

    protected int|string|array $columnSpan = 1;

    protected int|array|null $columns = 1;

    protected function getStats(): array
    {
        $eventVisits = (int) Event::sum('attendance');
        $serviceUses = (int) Service::sum('students_served');
        $total = $eventVisits + $serviceUses;
        $students = Student::count();

        $perStudent = $students > 0
            ? ' · ~'.number_format($total / $students, 1).' per student'
            : '';

        return [
            Stat::make('Student Impact', number_format($total))
                ->description(number_format($eventVisits).' event visits + '.number_format($serviceUses).' service uses'.$perStudent)
                ->icon('heroicon-o-sparkles'),
        ];
    }
}
