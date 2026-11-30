<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\Service;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ServiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('name')
                    ->label('Service Name'),
                TextEntry::make('category')
                    ->formatStateUsing(fn (?string $state): string => Service::CATEGORIES[$state] ?? (string) $state)
                    ->badge(),
                TextEntry::make('students_served')
                    ->label('Students served')
                    ->numeric(),
                TextEntry::make('operating_cost')
                    ->label('Operating cost')
                    ->money('USD'),
                TextEntry::make('cost_per_student')
                    ->label('Cost per student')
                    ->state(fn (Service $record): ?float => $record->cost_per_student)
                    ->money('USD')
                    ->placeholder('-'),
                // The service's range across all entries with this name (each entry is one period),
                // with this entry's own date underneath when it differs.
                TextEntry::make('start_date')
                    ->label('Start')
                    ->state(fn (Service $record) => Service::rangeFor($record->name)['start'])
                    ->date()
                    ->placeholder('-')
                    ->helperText(fn (Service $record): ?string => $record->start_date
                        && ! $record->start_date->equalTo(Service::rangeFor($record->name)['start'])
                            ? 'This entry: '.$record->start_date->format('M j, Y')
                            : null),
                TextEntry::make('end_date')
                    ->label('End')
                    ->state(fn (Service $record) => Service::rangeFor($record->name)['end'])
                    ->date()
                    ->placeholder('-')
                    ->helperText(fn (Service $record): ?string => $record->end_date
                        && ! $record->end_date->equalTo(Service::rangeFor($record->name)['end'])
                            ? 'This entry: '.$record->end_date->format('M j, Y')
                            : null),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }
}
