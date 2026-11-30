<?php

namespace App\Filament\Resources\Offices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;

class OfficesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Office Name')
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('office_id')
                    ->label('Office ID')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')
                    ->label('Email')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('office_head')
                    ->label('Head of Office')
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
            ])
            ->filters([
                Filter::make('budget')
                    ->form([
                        TextInput::make('min')
                            ->numeric()
                            ->label('Minimum Budget'),
            
                        TextInput::make('max')
                            ->numeric()
                            ->label('Maximum Budget'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min'],
                                fn (Builder $query, $value) =>
                                    $query->where('budget', '>=', $value)
                            )
                            ->when(
                                $data['max'],
                                fn (Builder $query, $value) =>
                                    $query->where('budget', '<=', $value)
                            );
                    }),
            
                Filter::make('spent')
                    ->form([
                        TextInput::make('min')
                            ->numeric()
                            ->label('Minimum Spent'),
            
                        TextInput::make('max')
                            ->numeric()
                            ->label('Maximum Spent'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min'],
                                fn (Builder $query, $value) =>
                                    $query->where('spent', '>=', $value)
                            )
                            ->when(
                                $data['max'],
                                fn (Builder $query, $value) =>
                                    $query->where('spent', '<=', $value)
                            );
                    }),
            
                Filter::make('remaining_budget')
                    ->form([
                        TextInput::make('min')
                            ->numeric()
                            ->label('Minimum Remaining'),
            
                        TextInput::make('max')
                            ->numeric()
                            ->label('Maximum Remaining'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min'],
                                fn (Builder $query, $value) =>
                                    $query->where('remaining_budget', '>=', $value)
                            )
                            ->when(
                                $data['max'],
                                fn (Builder $query, $value) =>
                                    $query->where('remaining_budget', '<=', $value)
                            );
                    }),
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
