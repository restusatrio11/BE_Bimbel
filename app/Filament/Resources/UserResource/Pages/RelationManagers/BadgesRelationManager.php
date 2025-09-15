<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class BadgesRelationManager extends RelationManager
{
    protected static string $relationship = 'userBadges'; // relasi di model User

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('badge_id')
                ->relationship('badge', 'name')
                ->required(),
            Forms\Components\DatePicker::make('awarded_at')->default(now()),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('badge.name')->label('Badge'),
                Tables\Columns\TextColumn::make('created_at')->label('Awarded_at')->date(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }
}
