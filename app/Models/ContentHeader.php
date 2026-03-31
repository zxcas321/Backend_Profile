<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class ContentHeader extends Model
{
    protected $table = 'content_headers';

    public function menu(): MorphToMany
    {
        return $this->morphedByMany(Page::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function companyprofile(): MorphToMany
    {
        return $this->morphedByMany(CompanyProfile::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function management(): MorphToMany
    {
        return $this->morphedByMany(ContentManagement::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function certification(): MorphToMany
    {
        return $this->morphedByMany( ContentCertification::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id'
        );
    }

    public function contentsupportingprofession(): MorphToMany
    {
        return $this->morphedByMany(ContentSupportingProfession::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function k3(): MorphToMany
    {
        return $this->morphedByMany(ContentK3::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function posts(): MorphToMany
    {
        return $this->morphedByMany(Posts::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function companyGovernances(): MorphToMany
    {
        return $this->morphedByMany(CompanyGovernances::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function contentService() : MorphToMany
    {
        return $this->morphedByMany(ContentService::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id');
    }

    public function investors(): MorphToMany
    {
        return $this->morphedByMany(Investor::class, 'contentable', 'contentables', 'content_header_id', 'contentable_id')->withPivot('content_header_id');;
    }
}
