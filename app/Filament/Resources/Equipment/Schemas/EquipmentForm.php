<?php

namespace App\Filament\Resources\Equipment\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EquipmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image')
                    ->label('Фотография')
                    ->image()
                    ->disk('public')
                    ->directory('equipment')
                    ->visibility('public')
                    ->preserveFilenames(),
                Textarea::make('description')
                    ->label('Описание')
                    ->columnSpanFull(),
            ]);
    }
}
