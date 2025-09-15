<?php
namespace App\Filament\Resources\QuestionResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\QuestionResource;
use Illuminate\Routing\Router;


class QuestionApiService extends ApiService
{
    protected static string | null $resource = QuestionResource::class;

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
