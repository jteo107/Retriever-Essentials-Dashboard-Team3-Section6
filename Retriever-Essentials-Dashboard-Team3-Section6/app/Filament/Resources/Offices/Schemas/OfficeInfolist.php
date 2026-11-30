<?php

namespace App\Filament\Resources\Offices\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OfficeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Office Name'),
                TextEntry::make('office_id')
                    ->label('Office ID'),
                TextEntry::make('email')
                    ->label('Email Address'),
                TextEntry::make('office_head')
                    ->label('Head of Office'),
                TextEntry::make('budget')
                    ->prefix('$')
                    ->label('Total Budget'),
                TextEntry::make('remaining_budget')
                    ->label('Remaining Budget')
                    ->prefix('$')
                    ->money('USD'),
            ]);
    }
}
