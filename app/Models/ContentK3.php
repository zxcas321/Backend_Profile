<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Facades\Sqids;
use App\Services\SqidsService;
use App\Traits\LogUser;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class ContentK3 extends Model implements HasMedia
{
    use SoftDeletes, HasFactory, LogUser, InteractsWithMedia;

    protected $table = 'content_k3';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',

        'lang',
        'name', 

        'is_published',
        'published_at',
        'sequence_number',
    ];
    
    protected $appends = ['pdf_file'];   

    public function resolveRouteBinding($value, $field = null)
    {
        $id = (new SqidsService())->decode($value);
        return $this->where('id', $id)->firstOrFail();
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('pdf')
            ->singleFile();
    }

    public function getPdfUuidAttribute(): ?string
    {
        return $this->getFirstMedia('pdf')?->uuid;
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(ContentHeader::class, 'contentable');
    }
}
