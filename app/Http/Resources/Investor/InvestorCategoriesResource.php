<?php

namespace App\Http\Resources\Investor;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvestorCategoriesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'lang'      => $this->lang,
            'title'     => $this->title,
            'children'  => InvestorCategoriesResource::collection($this->whenLoaded('children')),
        ];
    }
}
