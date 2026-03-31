<?php

namespace App\Models;

use App\Facades\Sqids;
use App\Services\SqidsService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


class Posts extends Model implements HasMedia
{
    use SoftDeletes, HasFactory, InteractsWithMedia;

    protected $table = 'posts';

    protected $casts = [
        'published_at' => 'datetime'
    ];

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'post_category_id',
        'title',
        'slug',
        'body',
        'is_published',
        'published_at'
    ];

    public function parent()
    {
        return $this->belongsTo(PostCategories::class, 'post_category_id')->withTrashed();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(320)
            ->height(180)
            ->sharpen(10)
            ->nonQueued();
    }

    public function getBannerAttribute(): ?string
    {
        return $this->getFirstMediaUrl('banner', 'thumb') ?: null;
    }


    public function getPdfUuidAttribute(): ?string
    {
        return $this->getFirstMedia('banner')?->uuid;
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(ContentHeader::class, 'contentable');
    }

}
