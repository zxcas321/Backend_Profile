<?php

namespace App\Http\Resources;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageUserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $banner = $this->getFirstMedia('banner');
        $lang = $request->get('lang', 'id');

        $detail = $this->details->where('lang', $lang)->first();

        return [
            'id'            => $this->id,
            'lang'          => $detail->lang,
            'title'         => $detail->title,
            'description'   => $detail->subtitle,
            'banner_url'    => $banner ? $banner->uuid : null,
            'children' => PageUserResource::collection(
                $this->whenLoaded('children')
            ),
        ];
    }
}
