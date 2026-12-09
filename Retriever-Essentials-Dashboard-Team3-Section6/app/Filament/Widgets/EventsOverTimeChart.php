<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ExportsChart;
use App\Models\Event;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class EventsOverTimeChart extends ChartWidget
{
    use ExportsChart;

    protected static ?int $sort = 12;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Event Attendance by Month';

    protected ?string $description = 'Total attendees at events held each month';

    protected ?string $emptyStateDescription = 'No events have been recorded yet.';

    protected function getType(): string
    {
        return 'bar';
    }

    public function isEmpty(): bool
    {
        return Event::count() === 0;
    }

    protected function getData(): array
    {
        $months = Event::query()
            ->get(['event_date', 'attendance'])
            ->groupBy(fn ($e) => $e->event_date->format('Y-m'))
            ->sortKeys();

        return [
            'labels' => $months->keys()->map(fn ($k) => Carbon::createFromFormat('Y-m', $k)->format('M Y'))->all(),
            'datasets' => [[
                'label' => 'Attendees',
                'data' => $months->map(fn ($g) => (int) $g->sum('attendance'))->values()->all(),
                'backgroundColor' => '#8b5cf6',
            ]],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
