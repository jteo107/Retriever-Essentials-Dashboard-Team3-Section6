<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ExportsChart;
use App\Models\Event;
use App\Models\StudentOrg;
use Filament\Widgets\ChartWidget;

class StudentOrgEventAttendanceChart extends ChartWidget
{
    use ExportsChart;

    protected static ?int $sort = 7;

    protected ?string $heading = 'Event Attendance by Student Org';

    protected ?string $description = 'Total attendees across each org\'s events';

    protected ?string $emptyStateDescription = 'No student org events have been recorded yet.';

    protected function getType(): string
    {
        return 'bar';
    }

    public function isEmpty(): bool
    {
        return ! Event::whereNotNull('student_org_id')->exists();
    }

    protected function getData(): array
    {
        $orgs = StudentOrg::query()
            ->join('events', 'events.student_org_id', '=', 'student_orgs.id')
            ->selectRaw('student_orgs.name, COALESCE(SUM(events.attendance), 0) as total')
            ->groupBy('student_orgs.id', 'student_orgs.name')
            ->orderByDesc('total')
            ->orderBy('student_orgs.name')
            ->get();

        return [
            'labels' => $orgs->pluck('name')->all(),
            'datasets' => [[
                'label' => 'Attendees',
                'data' => $orgs->pluck('total')->map(fn ($n) => (int) $n)->all(),
                'backgroundColor' => '#8b5cf6',
            ]],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
