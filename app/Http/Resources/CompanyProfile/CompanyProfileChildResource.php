<?php

namespace App\Http\Resources\CompanyProfile;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyProfileChildResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $group = $this->resource;

        $header = $group->first()->headers->first();

        return [
            'header_id' => $header->id,

            'parent_id' => optional($group->first()->parent)->id,
            
            'created_at' => $group->first()->created_at,
            'updated_at' => $group->first()->updated_at,

            'details' => $group->mapWithKeys(function ($item) {
                return [
                    $item->lang => [
                        'id' => $item->id,
                        'title' => $item->title,
                        'subtitle' => $item->subtitle,
                        'description' => $item->description,
                        'icon' => $item->icon,
                    ]
                ];
            }),
        ];
    }
}