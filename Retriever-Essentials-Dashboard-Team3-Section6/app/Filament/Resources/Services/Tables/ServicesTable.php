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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ServicesTable
{
    private const COST_PER_STUDENT_SQL = 'CASE WHEN students_served > 0 THEN operating_cost * 1.0 / students_served END';

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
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
                    ->sortable(),
                TextColumn::make('category')
                    ->formatStateUsing(fn (?string $state): string => Service::CATEGORIES[$state] ?? (string) $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('students_served')
                    ->label('Students Served')
                    ->numeric()
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')),
                TextColumn::make('operating_cost')
                    ->label('Operating Cost')
                    ->money('USD')
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')->money('USD')),
                TextColumn::make('cost_per_student')
                    ->label('Cost / Student')
                    ->state(fn (Service $record): ?float => $record->cost_per_student)
                    ->money('USD')
                    ->placeholder('-')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query
                        ->orderByRaw(self::COST_PER_STUDENT_SQL.' '.($direction === 'desc' ? 'desc' : 'asc'))),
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
