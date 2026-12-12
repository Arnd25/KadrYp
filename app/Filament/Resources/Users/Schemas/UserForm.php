<?php

namespace App\Filament\Resources\Users\Schemas;

use App\UserRoles;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('avatar'),
                TextInput::make('phone')
                    ->mask('+7 999 999-99-99')
                    ->tel(),
                Select::make('role')
                    ->options(UserRoles::class)
                    ->default('User')
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
            ]);
    }
}
