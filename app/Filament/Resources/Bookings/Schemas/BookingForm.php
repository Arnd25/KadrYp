<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\BookingStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('hall_id')
                    ->relationship('hall', 'name')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('contact_name'),
                TextInput::make('contact_phone')
                    ->mask('+7 999 999-99-99')
                    ->tel(),
                TextInput::make('contact_email')
                    ->email(),
                Select::make('photographer_id')
                    ->relationship('photographer', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->user?->name ?? ('#'.$record->id))
                    ->searchable()
                    ->preload()
                    ->nullable(),
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('start_time')
                    ->required(),
                TimePicker::make('end_time')
                    ->required(),
                TextInput::make('total_price')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('₽'),
                Select::make('status')
                    ->required()
                    ->options(BookingStatus::class)
                    ->default(BookingStatus::New),
                Toggle::make('is_public')
                    ->label('Публичное (работы на странице зала)')
                    ->helperText('Если включено, фото из бронирования покажутся в блоке «Работы, снятые в этом зале».')
                    ->default(false),
            ]);
    }
}
