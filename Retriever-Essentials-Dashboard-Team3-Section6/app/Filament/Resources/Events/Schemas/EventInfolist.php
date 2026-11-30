<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EventInfolist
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
                TextEntry::make('name'),
                TextEntry::make('event_id'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('event_date')
                    ->dateTime(),
                TextEntry::make('location')
                    ->placeholder('-'),
                TextEntry::make('attendance')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('studentOrg.name')
                    ->label('Student org')
                    ->placeholder('-'),
            ]);
    }
}
