<?php

namespace App\Http\Resources\Certification;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $item = $this->items->first();
        $file = optional($item?->getFirstMedia('file'))->uuid;

        return [
            'id' => $this->id,
            'lang' => $this->lang,
            'title' => $this->title,
            'description' => $this->description,

            'items' => $item ? [
                'id' => $item->id,
                'title' => $item->title,
                'subtitle' => $item->subtitle,
                'description' => $item->description,
                'certification_number' => $item->certification_number,
                'registration_date' => $item->registration_date,
                'file_url' => $file,
            ] : null,
        ];
    }
}