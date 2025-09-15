<?php
namespace App\Filament\Resources\ForumThreadResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\ForumThreadResource;
use Illuminate\Routing\Router;


class ForumThreadApiService extends ApiService
{
    protected static string | null $resource = ForumThreadResource::class;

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
