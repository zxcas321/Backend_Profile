<?php

namespace App\Http\Resources\Supporting;

use App\Facades\Sqids;
use App\Services\SqidsService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $byLang = $this->contentsupportingprofession->groupBy('lang');

        return [
            'header_id'    => $this->id,
            'created_at'   => $this->created_at,
            'updated_at'   => $this->updated_at,
            'details' => $byLang->mapWithKeys(function ($items, $lang) {
                $item = $items->first();

                return [
                    $lang => [
                        'id'          => $item->id,
                        'title'       => $item->title,
                        'description' => $item->description,
                    ],
                ];
            }),
        ];
    }
}