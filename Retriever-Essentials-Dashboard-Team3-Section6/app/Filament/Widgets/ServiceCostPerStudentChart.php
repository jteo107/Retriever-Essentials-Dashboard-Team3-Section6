<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ExportsChart;
use App\Models\Service;
use Filament\Widgets\ChartWidget;

class ServiceCostPerStudentChart extends ChartWidget
{
    use ExportsChart;

    protected static ?int $sort = 10;

    protected ?string $heading = 'Cost per Student by Service';

    protected ?string $description = 'Operating cost ÷ students served, highest first';

    protected ?string $emptyStateDescription = 'No services have served any students yet.';

    protected function getType(): string
    {
        return 'bar';
    }

    public function isEmpty(): bool
    {
        return ! Service::where('students_served', '>', 0)->exists();
    }

    protected function getData(): array
    {
        // One bar per service: entries with the same name are periods of it, so combine them.
        $services = Service::query()
            ->selectRaw('name, SUM(students_served) as students, SUM(operating_cost) as cost')
            ->groupBy('name')
            ->having('students', '>', 0)
            ->get()
            ->map(fn ($row) => ['name' => $row->name, 'cost_per_student' => round((float) $row->cost / (int) $row->students, 2)])
            ->sortByDesc('cost_per_student')
            ->values();

        return [
            'labels' => $services->pluck('name')->all(),
            'datasets' => [[
                'label' => 'Cost per student ($)',
                'data' => $services->pluck('cost_per_student')->all(),
                'backgroundColor' => '#10b981',
            ]],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true]],
        ];
    }
}
