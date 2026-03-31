<?php

namespace App\Http\Resources\Investor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $headerId   = $this['header_id'];
        $items      = collect($this['details'])->keyBy('lang');
        $langs      = $items->keys();
        $details    = collect($langs)->map(function ($lang) use ($items) {
            $item = $items->get($lang);
            return [
                'lang'                  => $lang,
                'title'                 => $item?->title,
                'description'           => $item?->description,
                'investor_category_id'  => $item?->investor_category_id,
                'published_year'        => $item?->published_year,
                'cover_url'             => $item?->getFirstMedia('cover_url')?->uuid,
                'file_url'              => $item?->getFirstMedia('file_url')?->uuid,
                'file_type'             => $item?->getFirstMedia('file_url')?->extension,
            ];
        })->values();

        return [
            'header_id' => $headerId,
            'details'   => $details,
        ];
    }
}
