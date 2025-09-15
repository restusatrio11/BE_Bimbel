<?php

namespace App\Filament\Resources\PointShopItemResource\Pages;

use App\Filament\Resources\PointShopItemResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePointShopItem extends CreateRecord
{
    protected static string $resource = PointShopItemResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
