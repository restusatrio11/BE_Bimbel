<?php

namespace App\Filament\Resources\BadgeResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class BadgeTransformer extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'icon_url'    => $this->icon_url,
            'users_count' => $this->users_count,
            'users'       => $this->whenLoaded('users', function () {
                return $this->users->map(fn($user) => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ]);
            }),
        ];
    }
}
