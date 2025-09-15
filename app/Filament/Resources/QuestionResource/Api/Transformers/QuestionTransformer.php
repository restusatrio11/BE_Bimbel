<?php

namespace App\Filament\Resources\QuestionResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class QuestionTransformer extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'text'           => $this->text,
            'correct_answer' => $this->correct_answer,
            'explanation'    => $this->explanation,
            'subject'        => [
                'id'   => $this->subject?->id,
                'name' => $this->subject?->name,
            ],
            'created_at'     => $this->created_at->toDateTimeString(),
            'updated_at'     => $this->updated_at->toDateTimeString(),
        ];
    }
}
