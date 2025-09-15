<?php

namespace App\Filament\Resources\PointShopItemResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class PointShopItemTransformer extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'item_name'   => $this->item_name,
            'item_type'   => $this->item_type,
            'cost'        => $this->cost,
            'image_url'   => $this->image_url
                ? url('storage/' . $this->image_url)
                : null,
            'is_available'=> $this->is_available,
            'created_at'  => $this->created_at->toDateTimeString(),
            'updated_at'  => $this->updated_at->toDateTimeString(),
        ];
    }
}
