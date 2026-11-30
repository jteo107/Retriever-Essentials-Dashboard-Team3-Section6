<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ExportsChart;
use App\Models\StudentOrg;
use Filament\Widgets\ChartWidget;

class StudentOrgsByDepartmentChart extends ChartWidget
{
    use ExportsChart;

    protected static ?int $sort = 6;

    protected ?string $heading = 'Student Orgs by Department';

    protected ?string $emptyStateDescription = 'No student orgs have been created yet.';

    protected function getType(): string
    {
        return 'doughnut';
    }

    public function isEmpty(): bool
    {
        return StudentOrg::count() === 0;
    }

    protected function getData(): array
    {
        $counts = StudentOrg::query()
            ->selectRaw("COALESCE(NULLIF(department, ''), 'Not set') as dept, COUNT(*) as total")
            ->groupBy('dept')
            ->orderByDesc('total')
            ->orderBy('dept')
            ->pluck('total', 'dept');

        return [
            'labels' => $counts->keys()->all(),
            'datasets' => [[
                'label' => 'Student orgs',
                'data' => $counts->values()->map(fn ($n) => (int) $n)->all(),
                'backgroundColor' => ['#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ef4444', '#ec4899', '#14b8a6', '#9ca3af'],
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
