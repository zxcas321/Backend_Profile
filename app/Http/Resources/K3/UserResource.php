<?php

namespace App\Http\Resources\K3;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'lang'              => $this->lang,
            'name'              => $this->name,
            'pdf_url'           => $this->getFirstMedia('pdf')?->uuid,
            'sequence_number'   => $this->sequence_number,
            'published_at'      => $this->published_at,
        ];
    }
}
