<?php

namespace App\Http\Resources\ContentService;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'header_id'     => $this->header->first()->id,
            'parent_id'     => $this->parent_id !== null ? $this->parent_id : null,
            'lang'          => $this->lang,
            'title'         => $this->title,
            'children'      => CategoryResource::collection($this->whenLoaded('childrenRecursive')),
        ];
    }
}
