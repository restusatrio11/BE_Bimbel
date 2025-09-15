<?php

namespace App\Filament\Resources\ForumThreadResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\ForumThreadResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\ForumThreadResource\Api\Transformers\ForumThreadTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = ForumThreadResource::class;


    /**
     * Show ForumThread
     *
     * @param Request $request
     * @return ForumThreadTransformer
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

        return new ForumThreadTransformer($query);
    }
}
