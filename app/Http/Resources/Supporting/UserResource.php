<?php

namespace App\Http\Resources\Supporting;

use App\Facades\Sqids;
use App\Services\SqidsService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id'          => $this->id,
            'lang'        => $this->lang,
            'title'       => $this->title,
            'description' => $this->description,
        ];
    }
}