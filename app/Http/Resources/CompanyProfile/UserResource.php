<?php

namespace App\Http\Resources\CompanyProfile;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'lang' => $this->lang,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'icon' => $this->icon,
            'content' => $this->description,
            'children' => UserResource::collection($this->whenLoaded('children')),
        ];
    }
}