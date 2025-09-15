<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PointShopItemResource\Api\Transformers\PointShopItemTransformer;
use App\Filament\Resources\PointShopItemResource\Pages;
use App\Filament\Resources\PointShopItemResource\RelationManagers\PurchasesRelationManager;
use App\Models\PointShopItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PointShopItemResource extends Resource
{
    protected static ?string $model = PointShopItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationGroup = 'Gamifikasi';
    protected static ?string $navigationLabel = 'Point Shop';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Item')
                    ->schema([
                        Forms\Components\TextInput::make('item_name')
                            ->label('Nama Item')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('item_type')
                            ->label('Tipe Item')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('cost')
                            ->label('Harga (Poin)')
                            ->numeric()
                            ->prefix('Poin ')
                            ->required(),

                        Forms\Components\FileUpload::make('image_url')
                            ->label('Gambar')
                            ->image()
                            ->imagePreviewHeight('150')
                            ->directory('pointshop/items')
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_available')
                            ->label('Tersedia untuk Dibeli')
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Gambar')
                    ->square(),

                Tables\Columns\TextColumn::make('item_name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('item_type')
                    ->label('Tipe')
                    ->colors([
                        'primary',
                        'success' => fn ($state) => strtolower($state) === 'voucher',
                        'warning' => fn ($state) => strtolower($state) === 'badge',
                        'danger'  => fn ($state) => strtolower($state) === 'rare',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('cost')
                    ->label('Harga')
                    ->numeric()
                    ->sortable()
                    ->suffix(' Poin'),

                Tables\Columns\IconColumn::make('is_available')
                    ->label('Tersedia')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Update Terakhir')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Ketersediaan')
                    ->boolean()
                    ->trueLabel('Hanya yang tersedia')
                    ->falseLabel('Hanya yang tidak tersedia'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            PurchasesRelationManager::class,
        ];
    }

     public static function getApiTransformer()
    {
        return PointShopItemTransformer::class;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPointShopItems::route('/'),
            'create' => Pages\CreatePointShopItem::route('/create'),
            'view' => Pages\ViewPointShopItem::route('/{record}'),
            'edit' => Pages\EditPointShopItem::route('/{record}/edit'),
        ];
    }
}
