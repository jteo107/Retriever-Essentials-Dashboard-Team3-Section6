<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('event_id')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->columnSpanFull(),
                DateTimePicker::make('event_date')
                    ->required(),
                TextInput::make('location')
                    ->maxLength(255),
                TextInput::make('attendance')
                    ->integer()
                    ->minValue(0),
                Select::make('student_org_id')
                    ->label('Student Organization')
                    ->relationship('studentOrg', 'name'),
                TextInput::make('cost')
                    ->label('Event Cost')
                    ->numeric()
                    ->prefix('$')
                    ->default(0)
                    ->minValue(0)
                    ->required(),
            ]);
    }
}