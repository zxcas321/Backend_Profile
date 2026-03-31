<?php

namespace App\Http\Resources\ContentService;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceFormResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $services = $this->contentService;

        if ($services->isEmpty()) {
            return [
                'header_id' => $this->id,
                'details'   => [],
            ];
        }

        return [
            'header_id' => $this->id,
            'details'   => $this->mapLanguages($services),
        ];
    }

    protected function mapLanguages($services): array
    {
        $languages = ['id', 'en'];

        return collect($languages)->map(function ($lang) use ($services) {
            $item = $services->firstWhere('lang', $lang);

            return [
                'lang'        => $lang,
                'title'       => $item?->title ?? '',
                'category'    => $item?->category ?? '',
                'description' => $item?->description ?? '',
                'parent_id'   => $item?->parent_id,
            ];
        })->values()->toArray();
    }
}
