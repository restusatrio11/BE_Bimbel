<?php
namespace App\Filament\Resources\BadgeResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\BadgeResource;
use Illuminate\Routing\Router;


class BadgeApiService extends ApiService
{
    protected static string | null $resource = BadgeResource::class;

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
