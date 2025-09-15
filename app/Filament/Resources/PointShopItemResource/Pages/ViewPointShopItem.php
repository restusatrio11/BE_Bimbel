<?php

namespace App\Filament\Resources\PointShopItemResource\Pages;

use App\Filament\Resources\PointShopItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPointShopItem extends ViewRecord
{
    protected static string $resource = PointShopItemResource::class;

    protected function getActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
