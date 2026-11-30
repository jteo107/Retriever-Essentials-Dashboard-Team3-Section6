<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\Service;
use Filament\Forms\Components\DatePicker;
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
                // The period this entry's numbers cover. Entries with the same service name are that
                // service's periods; its overall range is earliest start to latest end across them.
                DatePicker::make('start_date')
                    ->label('Period start'),
                DatePicker::make('end_date')
                    ->label('Period end')
                    ->afterOrEqual('start_date')
                    ->helperText('To add another period of an existing service, create a new entry with the same service name.'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
