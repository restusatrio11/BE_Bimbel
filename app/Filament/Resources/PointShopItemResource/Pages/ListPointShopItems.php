<?php

namespace App\Filament\Resources\PointShopItemResource\Pages;

use App\Filament\Resources\PointShopItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPointShopItems extends ListRecords
{
    protected static string $resource = PointShopItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
