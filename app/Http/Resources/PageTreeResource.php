<?php

namespace App\Http\Resources;

use App\Facades\Sqids;
use App\Services\SqidsService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageTreeResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $excludeId = $request->exclude_id ?: null;

        return [
            'key' => $this->id,
            'label' => $this->name,
            'children' => PageTreeResource::collection(
                $excludeId
                    ? $this->children()->where('id', '!=', $excludeId)->get()
                    : $this->children()->get()
            ),
        ];
    }
}
