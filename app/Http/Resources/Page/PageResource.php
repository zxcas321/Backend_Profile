<?php

namespace App\Http\Resources\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'slug'       => $this->slug,
            'status'     => $this->status,
            'order'      => $this->order,
            'parent_id'  => $this->parent_id,
            'parent'     => $this->whenLoaded('parent', fn() => [
                'id'    => $this->parent->id,
                'title' => $this->parent->title,
                'slug'  => $this->parent->slug,
            ]),
            'children'   => PageResource::collection($this->whenLoaded('children')),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}