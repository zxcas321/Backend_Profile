<?php

namespace App\Http\Resources\ContentService;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'header_id'     => $this->header->first()?->id,
            'parent_id'     => $this->parent_id !== null ? $this->parent_id : null,
            'lang'          => $this->lang,
            'category'      => $this->category,
            'title'         => $this->title,
            'description'   => $this->description,
            'created_by'    => $this->created_by,
            'updated_By'    => $this->updated_by,
            'children'      => AdminResource::collection($this->whenLoaded('childrenRecursive')),
        ];
    }
}
