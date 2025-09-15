<?php

namespace App\Filament\Resources\ForumThreadResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class ForumThreadTransformer extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'content'   => $this->content,
            'author'    => $this->user?->name,
            'category'  => $this->category?->name,
            'tags'      => $this->tags->pluck('name'),
            'is_pinned' => $this->is_pinned,
            'is_locked' => $this->is_locked,
            'created_at'=> $this->created_at->toDateTimeString(),
        ];
    }
}
