<?php

namespace App\Http\Resources\Post;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class PostFormResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $headerId = $this['header_id'];
        $items = collect($this['details'])->keyBy(function ($item) {
            return $item->parent?->lang;
        });
        $details = collect(['id', 'en'])->map(function ($lang) use ($items) {
            $item = $items->get($lang);
            return [
                'lang' => $lang,
                'title' => $item?->title,
                'slug'  => $item?->slug,
                'body'  => $item?->body,
                'banner'=> $item?->getFirstMedia('banner')?->uuid,
                'post_category_id' => $item?->post_category_id,
                'is_published' => $item?->is_published,
                'published_at' => $item?->published_at,
            ];
        })->values();

        return [
            'header_id' => $headerId,
            'details'   => $details,
        ];
    }
}

