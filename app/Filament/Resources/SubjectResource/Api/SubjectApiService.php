<?php
namespace App\Filament\Resources\SubjectResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\SubjectResource;
use Illuminate\Routing\Router;


class SubjectApiService extends ApiService
{
    protected static string | null $resource = SubjectResource::class;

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
