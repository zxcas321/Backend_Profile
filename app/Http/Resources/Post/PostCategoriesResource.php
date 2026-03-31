<?php

namespace App\Http\Resources\Post;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostCategoriesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return[
            'id'    => $this->id,
            'lang'  => $this->lang,
            'title' => $this->title,
        ];
    }
}
