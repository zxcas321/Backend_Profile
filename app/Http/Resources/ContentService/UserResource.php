<?php

namespace App\Http\Resources\ContentService;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'parent_id'     => $this->parent_id !== null ? $this->parent_id : null,
            'lang'          => $this->lang,
            'category'      => $this->category,
            'title'         => $this->title,
            'description'   => $this->description,
            'children'      => UserResource::collection($this->whenLoaded('childrenRecursive')),
        ];
    }
}
