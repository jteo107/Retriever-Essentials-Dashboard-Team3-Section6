<?php

namespace App\Filament\Resources\Services\Tables;

use App\Models\Service;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ServicesTable
{
    private const COST_PER_STUDENT_SQL = 'CASE WHEN students_served > 0 THEN operating_cost * 1.0 / students_served END';

    // A service's range across all entries with the same name, for sorting the Start/End columns
    // (services with no dates sort last either way).
    private const RANGE_START_SQL = '(SELECT MIN(s2.start_date) FROM services s2 WHERE s2.name = services.name)';

    private const RANGE_END_SQL = '(SELECT MAX(s2.end_date) FROM services s2 WHERE s2.name = services.name)';

    /**
     * "This entry: Aug 24, 2026 – Dec 18, 2026", for the Start/End tooltips.
     */
    private static function entryPeriod(Service $record): ?string
    {
        if (! $record->start_date && ! $record->end_date) {
            return null;
        }

        return 'This entry: '.($record->start_date?->format('M j, Y') ?? '?').' – '.($record->end_date?->format('M j, Y') ?? '?');
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            // Optional: group the list by service, with each service's range and subtotals.
            ->groups([
                Group::make('name')
                    ->label('Service')
                    ->collapsible()
                    ->getDescriptionFromRecordUsing(fn (Service $record): ?string => Service::rangeLabel($record->name)),
            ])
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->label('Service')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('category')
                    ->formatStateUsing(fn (?string $state): string => Service::CATEGORIES[$state] ?? (string) $state)
                    ->badge()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('students_served')
                    ->label('Students Served')
                    ->numeric()
                    ->sortable()
                    ->summarize(Sum::make()->label('Total'))
                    ->toggleable(),
                TextColumn::make('operating_cost')
                    ->label('Operating Cost')
                    ->money('USD')
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')->money('USD'))
                    ->toggleable(),
                TextColumn::make('cost_per_student')
                    ->label('Cost / Student')
                    ->state(fn (Service $record): ?float => $record->cost_per_student)
                    ->money('USD')
                    ->placeholder('-')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query
                        ->orderByRaw(self::COST_PER_STUDENT_SQL.' '.($direction === 'desc' ? 'desc' : 'asc')))
                    ->toggleable(),
                // The service's range: earliest start / latest end across all entries with this name
                // (each entry is one period). Hover shows this entry's own period.
                TextColumn::make('start_date')
                    ->label('Start')
                    ->state(fn (Service $record) => Service::rangeFor($record->name)['start'])
                    ->date()
                    ->placeholder('-')
                    ->tooltip($entryPeriod = fn (Service $record): ?string => self::entryPeriod($record))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query
                        ->orderByRaw(self::RANGE_START_SQL.' IS NULL, '.self::RANGE_START_SQL.' '.($direction === 'desc' ? 'desc' : 'asc')))
                    ->toggleable(),
                TextColumn::make('end_date')
                    ->label('End')
                    ->state(fn (Service $record) => Service::rangeFor($record->name)['end'])
                    ->date()
                    ->placeholder('-')
                    ->tooltip($entryPeriod)
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query
                        ->orderByRaw(self::RANGE_END_SQL.' IS NULL, '.self::RANGE_END_SQL.' '.($direction === 'desc' ? 'desc' : 'asc')))
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options(Service::CATEGORIES)
                    ->multiple(),

                SelectFilter::make('name')
                    ->label('Service')
                    ->options(fn (): array => Service::query()
                        ->distinct()
                        ->orderBy('name')
                        ->pluck('name', 'name')
                        ->all())
                    ->multiple()
                    ->searchable(),

                self::rangeFilter('students_served', 'Students served'),
                self::rangeFilter('operating_cost', 'Operating cost', '$'),
                self::rangeFilter('cost_per_student', 'Cost per student', '$', self::COST_PER_STUDENT_SQL),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * A min/max filter for a numeric column (or SQL expression, when $sql is given).
     */
    private static function rangeFilter(string $name, string $label, ?string $prefix = null, ?string $sql = null): Filter
    {
        $apply = function (Builder $query, string $operator, mixed $value) use ($name, $sql): Builder {
            // For a computed expression, inline the number rather than binding it: SQLite binds it as
            // text, and an expression (unlike a column) won't convert text to a number before comparing.
            // Safe to inline because it is forced to a float first.
            return $sql
                ? $query->whereRaw(sprintf('(%s) %s %F', $sql, $operator, (float) $value))
                : $query->where($name, $operator, (float) $value);
        };

        $money = fn ($value): string => $prefix.number_format((float) $value, $prefix ? 2 : 0);

        return Filter::make($name)
            ->schema([
                TextInput::make('min')->label("Min {$label}")->numeric()->minValue(0)->prefix($prefix),
                TextInput::make('max')->label("Max {$label}")->numeric()->minValue(0)->prefix($prefix),
            ])
            ->columns(2)
            ->query(fn (Builder $query, array $data): Builder => $query
                ->when(filled($data['min'] ?? null), fn (Builder $q) => $apply($q, '>=', $data['min']))
                ->when(filled($data['max'] ?? null), fn (Builder $q) => $apply($q, '<=', $data['max'])))
            ->indicateUsing(fn (array $data): array => array_values(array_filter([
                filled($data['min'] ?? null) ? "{$label} ≥ ".$money($data['min']) : null,
                filled($data['max'] ?? null) ? "{$label} ≤ ".$money($data['max']) : null,
            ])));
    }
}
