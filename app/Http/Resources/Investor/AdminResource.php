<?php

namespace App\Http\Resources\Investor;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $filemedia = $this->getFirstMedia('file_url');

        return [
            'id'                    => $this->id,
            'header_id'             => $this->header->first()->id,
            'investor_category_id'  => $this->investor_category_id,
            'lang'                  => $this->lang,
            'title'                 => $this->title,
            'description'           => $this->description,
            'cover_url'             => $this->getFirstMedia('cover_url')?->uuid,
            'file_url'              => $filemedia?->uuid,
            'file_type'             => $filemedia?->extension,
            'published_year'        => $this->published_year,
            'created_by'            => $this->created_by ?? null,
            'updated_by'            => $this->updated_by ?? null,
        ];
    }
}
