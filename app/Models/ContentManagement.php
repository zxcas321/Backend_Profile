<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ContentManagement extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $table = 'content_managements';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'type',
        'lang',
        'name',
        'position',
        'start_period',
        'end_period',
        'description',
        'sequence_number',
    ];

    public function getEncodedIdAttribute()
    {
        return Sqids::encode($this->id);
    }

    public static function findBySqid(string $encodedId)
    {
        $id = Sqids::decode($encodedId);
        return static::findOrFail($id);
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(
            ContentHeader::class,
            'contentable',
            'contentables',
            'contentable_id',
            'content_header_id'
        );
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaCollection('photo')->singleFile();
    }
}
