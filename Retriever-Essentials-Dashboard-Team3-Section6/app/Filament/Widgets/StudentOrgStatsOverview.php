<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\StudentOrg;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StudentOrgStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Student Orgs';

    protected function getStats(): array
    {
        $orgs = StudentOrg::withCount('students')->get();
        $largest = $orgs->sortByDesc('students_count')->first();

        $orgEvents = Event::whereNotNull('student_org_id');
        $eventCount = (clone $orgEvents)->count();
        $eventAttendance = (int) (clone $orgEvents)->sum('attendance');

        return [
            Stat::make('Student Orgs', $orgs->count())
                ->description($orgs->pluck('department')->filter()->unique()->count().' departments')
                ->icon('heroicon-o-building-library'),

            Stat::make('Avg. Members per Org', $orgs->isEmpty() ? '—' : number_format($orgs->avg('students_count'), 1))
                ->description(number_format($orgs->sum('students_count')).' memberships total')
                ->icon('heroicon-o-users'),

            // A name, not a number: 'fi-stat-text-value' (umbc-theme.blade.php) sizes it to fit the card on one line.
            Stat::make('Largest Org', $largest?->name ?? '—')
                ->description($largest ? $largest->students_count.' members' : 'No orgs yet')
                ->icon('heroicon-o-trophy')
                ->extraAttributes(['class' => 'fi-stat-text-value', 'title' => $largest?->name]),

            Stat::make('Org Events Hosted', $eventCount)
                ->description(number_format($eventAttendance).' total attendees')
                ->icon('heroicon-o-calendar-days'),
        ];
    }
}
