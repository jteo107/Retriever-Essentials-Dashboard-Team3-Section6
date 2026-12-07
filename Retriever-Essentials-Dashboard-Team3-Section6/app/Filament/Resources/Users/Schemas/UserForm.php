<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at')
                    ->label('Date Email Verified'),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(),
                Toggle::make('is_admin')
                    ->label('Administrator Status')
                    ->required(),
                Textarea::make('two_factor_secret')
                    ->label('Two Factor Secret')
                    ->columnSpanFull(),
                Textarea::make('two_factor_recovery_codes')
                    ->label('Recovery Code')
                    ->columnSpanFull(),
                DateTimePicker::make('two_factor_confirmed_at')
                    ->label('Date Two Factor Confirmed'),
            ]);
    }
}
