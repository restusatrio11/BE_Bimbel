<?php

namespace App\Filament\Resources\PointShopItemResource\Pages;

use App\Filament\Resources\PointShopItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPointShopItem extends EditRecord
{
    protected static string $resource = PointShopItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
