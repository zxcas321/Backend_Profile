<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardCount extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'pages'         => $this['pages'],
            'about'         => $this['about'],
            'management'    => $this['management'],
            'certification' => $this['certification'],
            'supporting'    => $this['supporting'],
            'service'       => $this['service'],
            'investor'      => $this['investor'],
            'governance'    => $this['governance'],
            'post'          => $this['post'],
            'k3'            => $this['k3'],
        ];
    }
}