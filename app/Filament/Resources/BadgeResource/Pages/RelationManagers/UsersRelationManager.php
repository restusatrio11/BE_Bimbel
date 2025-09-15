<?php
// app/Filament/Resources/BadgeResource/RelationManagers/UsersRelationManager.php
namespace App\Filament\Resources\BadgeResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'users'; // nama relasi di model Badge

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('User Name')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->sortable(),
                Tables\Columns\TextColumn::make('pivot.created_at')->label('Awarded At')->dateTime(),
            ]);
    }
}
