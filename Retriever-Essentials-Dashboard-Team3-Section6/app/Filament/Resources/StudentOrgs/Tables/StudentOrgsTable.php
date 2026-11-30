<?php

namespace App\Filament\Resources\StudentOrgs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentOrgsTable
{
    public static function configure(Table $table): Table
    {
        return $table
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
                    ->label('Organization Name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('OrgID')
                    ->label('Org ID')
                    ->searchable(),
                TextColumn::make('attendance')
                    ->label('Attendance')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('department')
                    ->searchable(),
                TextColumn::make('budget')
                    ->sortable()
                    ->label('Total Budget'),
                TextColumn::make('remaining_budget')
                    ->sortable()
                    ->label('Remaining Budget')
                    ->money('USD'),
            ])
            ->filters([
                //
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
}
