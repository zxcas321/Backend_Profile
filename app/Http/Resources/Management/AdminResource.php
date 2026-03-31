<?php

namespace App\Http\Resources\Management;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {

        $management = $this->management->groupBy('lang');

        return [
            'header_id' => $this->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'details' => $management->mapWithKeys(
                function ($items, $lang) {
                    $item = $items->first();

                    return [
                        $lang => [
                            'id' => $item->id,
                            'type' => $item->type,
                            'sequence_number' => $item->sequence_number,
                            'start_period' => $item->start_period,
                            'end_period' => $item->end_period,
                            'name' => $item->name,
                            'position' => $item->position,
                            'description' => $item->description,
                            'photo_url' => optional(
                                $item->getFirstMedia('photo')
                            )?->uuid,
                        ],
                    ];
                }
            ),
        ];
    }
}
