<?php

namespace App\Http\Resources\Certification;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $certificationsByLang = $this->certification->groupBy('lang');

        return [
            'header_id'  => $this->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'details' => $certificationsByLang->mapWithKeys(
                function ($certs, $lang) {
                    $cert = $certs->first();
                    $item = $cert->items->first();

                    return [
                        $lang => [
                            'id'          => $cert->id,
                            'title'       => $cert->title,
                            'description' => $cert->description,
                            'items'       => $item
                                ? new ContentCertificationItemResource($item)
                                : null,
                        ],
                    ];
                }
            ),
        ];
    }
}