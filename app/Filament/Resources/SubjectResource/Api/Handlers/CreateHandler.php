<?php
namespace App\Filament\Resources\SubjectResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\SubjectResource;
use App\Filament\Resources\SubjectResource\Api\Requests\CreateSubjectRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = SubjectResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Subject
     *
     * @param CreateSubjectRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateSubjectRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}