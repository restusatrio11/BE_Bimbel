<?php
namespace App\Filament\Resources\QuestionResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\QuestionResource;
use App\Filament\Resources\QuestionResource\Api\Requests\CreateQuestionRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = QuestionResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Question
     *
     * @param CreateQuestionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateQuestionRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}