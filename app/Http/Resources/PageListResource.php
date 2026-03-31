<?php

namespace App\Http\Resources;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageListResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $banner = $this->getFirstMedia('banner');

        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'name' => $this->name,
            'sequence_number' => $this->sequence_number,
            'is_active' => $this->is_active,
            'banner_uuid' => $banner ? $banner->uuid : null,
            'details' => PageDetailResource::collection($this->details),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
