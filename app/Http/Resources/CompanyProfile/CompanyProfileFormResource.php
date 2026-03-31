<?php

namespace App\Http\Resources\CompanyProfile;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class CompanyProfileFormResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var \App\Models\ContentHeader $this */

        $profiles = $this->companyprofile;

        $firstProfile = $profiles->first();

        return [
            'header_id' => $this->id,

            // 🔑 konteks tree (untuk edit child)
            'parent_id' => $firstProfile && $firstProfile->parent_id
                ? $firstProfile->parent_id
                : null,

            'details' => $profiles->map(fn ($item) => [
                'id' => $item->id,
                'lang'        => $item->lang,
                'title'       => $item->title,
                'subtitle'    => $item->subtitle,
                'description' => $item->description,
                'icon'        => $item->icon,
            ])->values(),
        ];
    }
}



