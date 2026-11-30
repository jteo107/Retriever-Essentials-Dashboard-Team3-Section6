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
        $services = Service::where('students_served', '>', 0)
            ->get()
            ->sortByDesc(fn (Service $service) => $service->cost_per_student)
            ->values();

        return [
            'labels' => $services->pluck('name')->all(),
            'datasets' => [[
                'label' => 'Cost per student ($)',
                'data' => $services->map(fn (Service $service) => $service->cost_per_student)->all(),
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
