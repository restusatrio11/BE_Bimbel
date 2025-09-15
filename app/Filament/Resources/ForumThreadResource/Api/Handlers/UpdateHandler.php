<?php
namespace App\Filament\Resources\ForumThreadResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\ForumThreadResource;
use App\Filament\Resources\ForumThreadResource\Api\Requests\UpdateForumThreadRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = ForumThreadResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update ForumThread
     *
     * @param UpdateForumThreadRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateForumThreadRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}