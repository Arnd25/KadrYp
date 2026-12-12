<?php

namespace App\Filament\Resources\Halls\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EquipmentRelationManager extends RelationManager
{
    protected static string $relationship = 'equipment';

    protected static ?string $title = 'Оборудование';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('quantity')
                ->label('Количество')
                ->numeric()
                ->required()
                ->default(1)
                ->minValue(1),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Название')
                    ->searchable(),
                TextColumn::make('pivot.quantity')
                    ->label('Кол-во'),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Добавить оборудование')
                    ->preloadRecordSelect()
                    ->recordTitle(fn ($record) => $record->name)
                    ->recordSelectSearchColumns(['name'])
                    ->form(fn (AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->label('Оборудование'),
                        TextInput::make('quantity')
                            ->label('Количество')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1),
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Изменить кол-во'),
                DetachAction::make()
                    ->label('Убрать'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
