<?php
namespace App\Filament\Resources\PointShopItemResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\PointShopItemResource;
use Illuminate\Routing\Router;


class PointShopItemApiService extends ApiService
{
    protected static string | null $resource = PointShopItemResource::class;

    public static function handlers() : array
    {
        return [
            Handlers\CreateHandler::class,
            Handlers\UpdateHandler::class,
            Handlers\DeleteHandler::class,
            Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class
        ];

    }
}
