<?php

namespace App\Services\Dashboard;

use App\Models\ContentHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{
    Posts,
    CompanyGovernances,
    ContentK3,
    ContentService,
    Investor,
    PageDetail,
    CompanyProfile,
    ContentCertification,
    ContentSupportingProfession,
    ContentManagement,
};

class DashboardService
{
    public function totalCount()
    {
        return [
        'pages'         => PageDetail::where('lang', 'id')->count(),
        'about'         => CompanyProfile::where('lang', 'id')->count(),
        'management'    => ContentManagement::where('lang', 'id')->count(),
        'certification' => ContentCertification::where('lang', 'id')->count(),
        'supporting'    => ContentSupportingProfession::where('lang', 'id')->count(),
        'service'       => ContentService::where('lang', 'id')->count(),
        'investor'      => Investor::where('lang', 'id')->count(),
        'governance'    => CompanyGovernances::where('lang', 'id')->count(),
        'post'          => Posts::whereHas('parent', function($q) {$q->where('lang', 'id');})->count(),
        'k3'            => ContentK3::where('lang', 'id')->count(),
        ];
    }
}
