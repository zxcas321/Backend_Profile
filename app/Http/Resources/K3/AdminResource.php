<?php

namespace App\Http\Resources\K3;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'header_id'         => $this->header->first()->id,
            'lang'              => $this->lang,
            'name'              => $this->name,
            'pdf_url'           => $this->getFirstMedia('pdf')?->uuid,
            'sequence_number'   => $this->sequence_number,
            'published_at'      => $this->published_at,
            'is_published'      => $this->is_published,
            'created_by'        => $this->created_by,
            'updated_by'        => $this->updated_by,
        ];
    }
}