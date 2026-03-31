<?php

namespace App\Http\Resources\Certification;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContentCertificationItemResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        $file = $this->getFirstMedia('file');

        return [
            'id'        => $this->id,
            'certification_id' => $this->certification_id,
            'lang'      => $this->lang,
            'title'     => $this->title,
            'description'  => $this->description,
            'subtitle'  => $this->subtitle,
            'certification_number' => $this->certification_number,
            'registration_date'    => $this->registration_date,
            'file_url' => optional(
                $this->getFirstMedia('file')
            )?->uuid,
        ];
    }
}
