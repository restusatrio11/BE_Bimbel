<?php
namespace App\Filament\Resources\PointShopItemResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\PointShopItemResource;
use App\Filament\Resources\PointShopItemResource\Api\Requests\CreatePointShopItemRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = PointShopItemResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create PointShopItem
     *
     * @param CreatePointShopItemRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreatePointShopItemRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}