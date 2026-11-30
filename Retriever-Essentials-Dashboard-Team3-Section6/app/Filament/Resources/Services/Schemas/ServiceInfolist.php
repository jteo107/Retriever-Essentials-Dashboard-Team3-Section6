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
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }
}
