<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentCertification extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'content_certifications';

    protected $hidden = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'lang',
        'title',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(ContentCertificationItem::class, 'certification_id', 'id');
    }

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
        return $this->morphToMany(ContentHeader::class, 'contentable', 'contentables', 'contentable_id', 'content_header_id');
    }
}
