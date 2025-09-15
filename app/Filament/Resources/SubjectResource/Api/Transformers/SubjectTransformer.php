<?php

namespace App\Filament\Resources\SubjectResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class SubjectTransformer extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'questions_count'=> $this->questions_count ?? $this->questions()->count(),
            'created_at'    => $this->created_at->toDateTimeString(),
            'updated_at'    => $this->updated_at->toDateTimeString(),
        ];
    }
}
