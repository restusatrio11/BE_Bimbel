<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class PurchasesRelationManager extends RelationManager
{
    protected static string $relationship = 'purchases'; // relasi di model User

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('point_shop_item_id')
                ->relationship('pointShopItem', 'name')
                ->required(),
            Forms\Components\TextInput::make('quantity')
                ->numeric()
                ->default(1),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pointShopItem.name')->label('Item'),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }
}
