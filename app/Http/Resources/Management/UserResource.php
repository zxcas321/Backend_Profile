<?php

namespace App\Http\Resources\Management;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'lang'            => $this->lang,
            'type'            => $this->type,
            'name'            => $this->name,
            'position'        => $this->position,
            'photo_url'       => optional($this->getFirstMedia('photo'))?->uuid,
            'start_date'      => $this->start_period,
            'end_date'        => $this->end_period,
            'description'     => $this->description,
            'sequence_number' => $this->sequence_number,
        ];
    }
}
