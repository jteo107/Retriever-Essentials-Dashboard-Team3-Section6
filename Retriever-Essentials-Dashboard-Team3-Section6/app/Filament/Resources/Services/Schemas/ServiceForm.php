<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Service Name')
                    ->placeholder('e.g. Food Pantry')
                    ->datalist(fn (): array => Service::query()->distinct()->orderBy('name')->pluck('name')->all())
                    ->required(),
                Select::make('category')
                    ->options(Service::CATEGORIES)
                    ->required(),
                TextInput::make('students_served')
                    ->label('Students served')
                    ->integer()
                    ->minValue(0)
                    ->required(),
                TextInput::make('operating_cost')
                    ->label('Operating cost')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('$')
                    ->required(),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
