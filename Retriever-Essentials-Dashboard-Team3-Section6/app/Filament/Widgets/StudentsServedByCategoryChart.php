<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ExportsChart;
use App\Models\Service;
use Filament\Widgets\ChartWidget;

class StudentsServedByCategoryChart extends ChartWidget
{
    use ExportsChart;

    protected static ?int $sort = 9;

    protected ?string $heading = 'Students Served by Category';

    protected ?string $emptyStateDescription = 'No services have been added yet.';

    protected function getType(): string
    {
        return 'doughnut';
    }

    public function isEmpty(): bool
    {
        return Service::count() === 0;
    }

    protected function getData(): array
    {
        $totals = Service::query()
            ->selectRaw('category, SUM(students_served) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $labels = [];
        $data = [];

        foreach (Service::CATEGORIES as $value => $label) {
            $labels[] = $label;
            $data[] = (int) ($totals[$value] ?? 0);
        }

        return [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Students served',
                'data' => $data,
                'backgroundColor' => ['#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ef4444', '#9ca3af'],
            ]],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
        ];
    }
}
