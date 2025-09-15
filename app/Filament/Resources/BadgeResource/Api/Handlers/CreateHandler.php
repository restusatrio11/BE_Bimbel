<?php
namespace App\Filament\Resources\BadgeResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\BadgeResource;
use App\Filament\Resources\BadgeResource\Api\Requests\CreateBadgeRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = BadgeResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Badge
     *
     * @param CreateBadgeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateBadgeRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}