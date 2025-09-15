<?php

namespace App\Filament\Resources\SubjectResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\SubjectResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\SubjectResource\Api\Transformers\SubjectTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = SubjectResource::class;


    /**
     * Show Subject
     *
     * @param Request $request
     * @return SubjectTransformer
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

        return new SubjectTransformer($query);
    }
}
