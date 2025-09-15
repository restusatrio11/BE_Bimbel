<?php

namespace App\Filament\Resources\BadgeResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\BadgeResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\BadgeResource\Api\Transformers\BadgeTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = BadgeResource::class;


    /**
     * Show Badge
     *
     * @param Request $request
     * @return BadgeTransformer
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

        return new BadgeTransformer($query);
    }
}
