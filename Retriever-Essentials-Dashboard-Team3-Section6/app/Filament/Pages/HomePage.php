<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Students\Widgets\StudentStatsOverview;
use App\Filament\Widgets\ServiceCostPerStudentChart;
use App\Filament\Widgets\ServiceStatsOverview;
use App\Filament\Widgets\StudentImpactWidget;
use App\Filament\Widgets\StudentOrgEventAttendanceChart;
use App\Filament\Widgets\StudentOrgMembersChart;
use App\Filament\Widgets\StudentOrgsByDepartmentChart;
use App\Filament\Widgets\StudentOrgStatsOverview;
use App\Filament\Widgets\StudentsByClassChart;
use App\Filament\Widgets\StudentsByMajorChart;
use App\Filament\Widgets\StudentsServedByCategoryChart;
use App\Filament\Widgets\TotalStudentsWidget;
use App\Filament\Resources\Offices\Widgets\OfficeStatsOverview;
use App\Filament\Resources\StudentOrgs\Widgets\StudentOrgBudgetOverview;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFilters;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use App\Filament\Widgets\EventStatsOverview;
use App\Filament\Widgets\EventsOverTimeChart;

class HomePage extends BaseDashboard
{
    // Keeps the selected section in the URL (?filters[section]=...) and in the session.
    use HasFilters;

    protected static ?string $title = 'Retriever Essentials Dashboard Homepage';

    // Sidebar label; the page title above is still used for the navbar heading and browser tab.
    protected static ?string $navigationLabel = 'Home';

    /**
     * Dashboard sections for the toggle in the top navbar, and the widgets in each.
     * The toggle itself is resources/views/filament/dashboard-section-toggle.blade.php.
     *
     * `rows` lays the section out as one Hero slide: each row's widgets sit side by side.
     * Selecting the section on the normal dashboard shows the same widgets (ordered by their $sort).
     * To add a section (e.g. Events), add an entry here.
     */
    private const SECTIONS = [
        'students' => [
            'label' => 'Students',
            'icon' => 'heroicon-o-user-group',
            'rows' => [
                [TotalStudentsWidget::class, StudentImpactWidget::class],
                [StudentStatsOverview::class],
                [StudentsByClassChart::class, StudentsByMajorChart::class],
            ],
        ],
        'orgs' => [
            'label' => 'Student Orgs',
            'icon' => 'heroicon-o-building-library',
            'rows' => [
                [StudentOrgStatsOverview::class],
                [StudentOrgBudgetOverview::class],
                [StudentOrgMembersChart::class, StudentOrgsByDepartmentChart::class, StudentOrgEventAttendanceChart::class],
            ],
        ],
        'offices' => [
            'label' => 'Offices',
            'icon' => 'heroicon-o-building-office-2',
            'rows' => [
                [OfficeStatsOverview::class],
            ],
        ],
        'services' => [
            'label' => 'Services',
            'icon' => 'heroicon-o-gift',
            'rows' => [
                [ServiceStatsOverview::class],
                [StudentsServedByCategoryChart::class, ServiceCostPerStudentChart::class],
            ],
        ],
        'events' => [
            'label' => 'Events',
            'icon' => 'heroicon-o-calendar-days',
            'rows' => [
                [EventStatsOverview::class],
                [EventsOverTimeChart::class],
            ],
        ],
    ];

    /**
     * "Hero" shows each section as a slide in a full-screen slideshow
     * (resources/views/filament/dashboard-hero.blade.php).
     */
    private const HERO = 'hero';

    /**
     * Toggle options: "All", each section, then "Hero", as key => [label, icon].
     *
     * @return array<string, array{label: string, icon: string}>
     */
    public static function sectionOptions(): array
    {
        return [
            'all' => ['label' => 'All', 'icon' => 'heroicon-o-squares-2x2'],
            ...array_map(fn (array $s) => ['label' => $s['label'], 'icon' => $s['icon']], self::SECTIONS),
            self::HERO => ['label' => 'Hero', 'icon' => 'heroicon-o-play-circle'],
        ];
    }

    public function content(Schema $schema): Schema
    {
        if (static::normalizeSection($this->filters['section'] ?? null) !== self::HERO) {
            return parent::content($schema);
        }

        // One slide per section, keeping only widgets the user can see and dropping empty rows/slides.
        $slides = collect(self::SECTIONS)
            ->map(fn (array $section): array => [
                'label' => $section['label'],
                'icon' => $section['icon'],
                'rows' => collect($section['rows'])
                    ->map(fn (array $row): array => array_values(array_filter($row, fn (string $w): bool => $w::canView())))
                    ->filter()
                    ->values()
                    ->all(),
            ])
            ->filter(fn (array $slide): bool => filled($slide['rows']))
            ->values()
            ->all();

        return $schema->components([
            View::make('filament.dashboard-hero')->viewData(['slides' => $slides]),
        ]);
    }

    /**
     * @return array<class-string>
     */
    private static function sectionWidgets(string $section): array
    {
        return array_merge(...self::SECTIONS[$section]['rows']);
    }

    /**
     * The selected section for the current request, read the same way the page reads it:
     * from the URL first, then from the section remembered in the session.
     */
    public static function currentSection(): string
    {
        $filters = request()->query('filters') ?? session()->get(md5(static::class).'_filters');

        return static::normalizeSection(is_array($filters) ? ($filters['section'] ?? null) : null);
    }

    private static function normalizeSection(mixed $section): string
    {
        return is_string($section) && (isset(self::SECTIONS[$section]) || $section === self::HERO) ? $section : 'all';
    }

    public function getWidgets(): array
    {
        $widgets = parent::getWidgets();
        $section = static::normalizeSection($this->filters['section'] ?? null);

        if ($section === 'all' || $section === self::HERO) {
            return $widgets;
        }

        $allowed = static::sectionWidgets($section);

        return array_values(array_filter(
            $widgets,
            fn ($widget): bool => in_array(is_string($widget) ? $widget : $widget->widget, $allowed, true),
        ));
    }
}
