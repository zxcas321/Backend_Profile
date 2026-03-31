<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Investor extends Model implements HasMedia
{
    use SoftDeletes, HasFactory, InteractsWithMedia;

    protected $table = 'content_investor';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'investor_category_id',
        'lang',
        'title',
        'description',
        'published_year',
    ];

    public function category()
    {
        return $this->belongsTo(InvestorCategory::class, 'investor_category_id');
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(ContentHeader::class, 'contentable')->withPivot('content_header_id');;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover_url')->singleFile();
        $this->addMediaCollection('file_url')->singleFile();
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('cover_url') ?: null;
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('file_url') ?: null;
    }

    public function getFileTypeAttribute(): ?string
    {
        $media = $this->getFirstMedia('file_url');

        return $media ? $media->extension : null;
    }
}
