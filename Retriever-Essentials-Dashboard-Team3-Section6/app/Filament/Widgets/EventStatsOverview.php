<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EventStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 11;

    protected ?string $heading = 'Events';

    protected function getStats(): array
    {
        $count = Event::count();
        $attendance = (int) Event::sum('attendance');
        $cost = (float) Event::sum('cost');

        return [
            Stat::make('Events Hosted', number_format($count))
                ->description(Event::whereNotNull('student_org_id')->count().' run by a student org')
                ->icon('heroicon-o-calendar-days'),

            Stat::make('Total Attendance', number_format($attendance))
                ->description('Across all events')
                ->icon('heroicon-o-users'),

            Stat::make('Avg. Attendance', $count > 0 ? number_format($attendance / $count, 1) : '—')
                ->description('Per event')
                ->icon('heroicon-o-calculator'),

            Stat::make('Total Event Cost', '$'.number_format($cost, 2))
                ->description($attendance > 0 ? '$'.number_format($cost / $attendance, 2).' per attendee' : 'No attendance yet')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
