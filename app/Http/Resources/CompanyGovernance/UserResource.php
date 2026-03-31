<?php

namespace App\Http\Resources\CompanyGovernance;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'lang'          => $this->lang,
            'title'         => $this->title,
            'description'   => $this->description,
        ];
    }
}
