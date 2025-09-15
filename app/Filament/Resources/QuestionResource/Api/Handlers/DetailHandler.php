<?php

namespace App\Filament\Resources\QuestionResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\QuestionResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\QuestionResource\Api\Transformers\QuestionTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = QuestionResource::class;


    /**
     * Show Question
     *
     * @param Request $request
     * @return QuestionTransformer
     */
    public function handler(Request $request)
    {
        $id = $request->route('id');
        
        $query = static::getEloquentQuery();

        $query = QueryBuilder::for(
            $query->where(static::getKeyName(), $id)
        )
            ->first();

        if (!$query) return static::sendNotFoundResponse();

        return new QuestionTransformer($query);
    }
}
