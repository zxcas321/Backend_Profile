<?php

namespace App\Http\Resources\CompanyProfile;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $parents = $this->companyprofile;

        return [
            'header_id' => $this->id,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'details' => $parents->mapWithKeys(function ($item) {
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

            'children' => CompanyProfileChildResource::collection(
                $parents->flatMap->children
                    ->groupBy(fn($child) => $child->headers->first()?->id)
            ),
        ];
    }
}
