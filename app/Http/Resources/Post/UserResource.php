<?php

namespace App\Http\Resources\Post;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'category_id'       => $this->parent?->id,
            'category_name'     => $this->parent?->title,
            'banners'           => $this->getFirstMedia('banner')?->uuid,
            'slug'              => $this->slug,
            'title'             => $this->title,
            'published_at'      => $this->published_at,
            'body'              => $this->body,
        ];
    }
}
