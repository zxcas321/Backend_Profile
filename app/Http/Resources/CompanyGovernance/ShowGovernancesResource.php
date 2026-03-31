<?php

namespace App\Http\Resources\CompanyGovernance;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowGovernancesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $headerId   = $this['header_id'];
        $items      = collect($this['details'])->KeyBy('lang');
        $langs      = $items->keys();
        $details    = $langs->map(function ($lang) use ($items) {
            $items = $items->get($lang);
            return [
                'lang'          => $lang,
                'title'         => $items->title,
                'description'   => $items->description,
            ];
        })->values();
        
        return [
            'header_id'     => $headerId,
            'details'       => $details,
        ];
    }
}