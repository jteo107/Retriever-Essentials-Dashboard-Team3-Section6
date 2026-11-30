<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentsTable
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
                // Shown by default: name, student ID, major, class. Everything else can be toggled on.
                TextColumn::make('name')
                    ->label('Student Name')
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('studentID')
                    ->label('Student ID')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('ethnicity')
                    ->label('Ethnicity')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('race')
                    ->label('Race')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'white' => 'White',
                        'black' => 'Black or African American',
                        'asian' => 'Asian',
                        'hispanic' => 'Hispanic or Latino',
                        'pacific_islander' => 'Pacific Islander',
                        'middle_eastern' => 'Middle Eastern or North African',
                        'native_american' => 'Native American or Indigenous',
                        'multiracial' => 'Mixed',
                        'other' => 'Other',
                        'not_specified' => 'Not Specified/Prefer not to say',
                        default => $state,
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('age')
                    ->numeric()
                    ->label('Age')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('major')
                    ->label('Major')
                    ->wrap()
                    ->toggleable(),
                IconColumn::make('transfer_status')
                    ->label('Transfer Status')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('first_gen')
                    ->label('First Gen Status')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('international')
                    ->label('International Status')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                // Class is text (freshman, sophomore, ...), so show it as text rather than a yes/no icon.
                TextColumn::make('student_class')
                    ->label('Student Class')
                    ->formatStateUsing(fn (?string $state): string => ucfirst((string) $state))
                    ->placeholder('-')
                    ->sortable()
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
