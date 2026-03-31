<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class ContentSupportingProfession extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'content_supporting_professions';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'lang',
        'title',
        'description',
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
}
