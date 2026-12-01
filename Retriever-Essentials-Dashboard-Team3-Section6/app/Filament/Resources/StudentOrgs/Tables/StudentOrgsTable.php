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
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('OrgID')
                    ->label('Org ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('attendance')
                    ->label('Attendance')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('department')
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('budget')
                    ->sortable()
                    ->label('Total Budget')
                    ->toggleable(),
                TextColumn::make('remaining_budget')
                    ->sortable()
                    ->label('Remaining Budget')
                    ->money('USD')
                    ->toggleable(),
                TextColumn::make('spent')
                    ->sortable()
                    ->label('Spent')
                    ->money('USD')
                    ->toggleable(),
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
