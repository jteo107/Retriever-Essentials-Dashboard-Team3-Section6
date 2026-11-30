<?php

namespace App\Filament\Resources\Offices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OfficeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Office Name')
                    ->required(),
                TextInput::make('office_id')
                    ->label('Office ID')
                    ->required()
                    ->unique(),
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->required(),
                TextInput::make('office_head')
                    ->label('Head of Office')
                    ->required(),
                TextInput::make('budget')
                    ->label('Total Budget')
                    ->numeric()
                    ->prefix('$')
                    ->required(),
                TextInput::make('spent')
                    ->label('Amount Spent')
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0)
                    ->required(),
                

            ]);
    }
}
