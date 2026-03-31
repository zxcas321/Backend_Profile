<?php

namespace App\Models;

use App\Traits\LogUser;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Page extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, LogUser, InteractsWithMedia;

    protected $table = 'pages';
    
    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'parent_id',
        'slug',
        'name',
        'sequence_number',
    ];

    public function parent()
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Page::class, 'parent_id')
            ->orderBy('sequence_number');
    }

    public function details()
    {
        return $this->hasMany(PageDetail::class);
    }

    public function detail()
    {
        return $this->hasOne(PageDetail::class);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaCollection('banner')->singleFile();
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(ContentHeader::class, 'contentable', 'contentables', 'contentable_id', 'content_header_id');
    }
}
