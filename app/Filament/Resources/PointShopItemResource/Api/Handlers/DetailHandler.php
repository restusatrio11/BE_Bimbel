<?php

namespace App\Filament\Resources\PointShopItemResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\PointShopItemResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\PointShopItemResource\Api\Transformers\PointShopItemTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = PointShopItemResource::class;


    /**
     * Show PointShopItem
     *
     * @param Request $request
     * @return PointShopItemTransformer
     */
    public function handler(Request $request)
    {
        $id = $request->route('id');
        
        $query = static::getEloquentQuery();

        $query = QueryBuilder::for(
            $query->where(static::getKeyName(), $id)
        )
            ->first();

        if (!$query) return static::sendNotFoundResponse();

        return new PointShopItemTransformer($query);
    }
}
