<?php

namespace App\Http\Resources\Post;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isPublic = $request->get('is_public', false);
        
        if ($this->relationLoaded('header')) {
            $rawHeaderId = optional($this->header->first())->id;
            $headerId = Sqids::encode($rawHeaderId);
        }

        if ($isPublic) {
            return [
                'id'           => $this->id,
                'lang'         => $this->parent->lang,
                'title'        => $this->title,
                'slug'         => $this->slug,
                'excerpt'      => str($this->body)->limit(100),
                'banner'       => $this->getFirstMedia('banner')?->uuid,
                'category_id'    => $this->parent->id,
                'category_title' => $this->parent->title,
                'published_at' => $this->published_at,
            ];
        }

        return [
            'id'           => $this->id,
            'header_id'    => $rawHeaderId,
            'lang'         => $this->parent->lang,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'body'         => $this->body,
            'banner'       => $this->getFirstMedia('banner')?->uuid,
            'category_id'    => $this->parent->id,
            'category_title' => $this->parent->title,
            'is_published' => $this->is_published,
            'published_at' => $this->published_at,
            'created_by'   => $this->created_by,
            'updated_by'   => $this->updated_by,
        ];
    }
}

