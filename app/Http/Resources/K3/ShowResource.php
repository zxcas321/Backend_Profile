<?php

namespace App\Http\Resources\K3;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $headerId   = $this['header_id'];
        $items      = collect($this['details'])->keyBy('lang');
        $first      = $items->first();
        $langs      = $items->keys();
        $details    = collect($langs)->map(function ($lang) use ($items) {
            $item = $items->get($lang);
            return [
                'lang'              => $lang,
                'name'              => $item?->name,
                'pdf_url'           => $item?->getFirstMedia('pdf')?->uuid,
            ];
        })->values();

        return [
            'header_id'         => $headerId,
            'sequence_number'   => $first?->sequence_number,
            'published_at'      => $first?->published_at,
            'is_published'      => $first?->is_published,
            'details'           => $details,
        ];
    }
}