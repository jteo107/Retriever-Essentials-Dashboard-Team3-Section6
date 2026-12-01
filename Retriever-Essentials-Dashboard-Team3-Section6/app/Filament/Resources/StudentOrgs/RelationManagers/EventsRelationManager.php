<?php

namespace App\Filament\Resources\StudentOrgs\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Resources\Events\EventResource;
use Filament\Actions\Action;

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    protected static ?string $recordTitleAttribute = 'name';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Event Name')
                    ->searchable(),

                TextColumn::make('event_date')
                    ->label('Date')
                    ->dateTime(),

                TextColumn::make('location'),

                TextColumn::make('attendance'),

                TextColumn::make('cost')
                    ->money('USD'),
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn ($record) => EventResource::getUrl('edit', [
                        'record' => $record,
                    ])),
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => EventResource::getUrl('view', [
                        'record' => $record,
                    ])),
            ]);
    }
}
