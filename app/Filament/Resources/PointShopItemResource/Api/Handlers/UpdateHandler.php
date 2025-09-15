<?php
namespace App\Filament\Resources\PointShopItemResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\PointShopItemResource;
use App\Filament\Resources\PointShopItemResource\Api\Requests\UpdatePointShopItemRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = PointShopItemResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update PointShopItem
     *
     * @param UpdatePointShopItemRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdatePointShopItemRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}