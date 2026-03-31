<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'content_abouts';
    protected $hidden = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'parent_id',
    ];

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'parent_id',
        'lang',
        'icon',
        'title',
        'subtitle',
        'description',
    ];

    public function parent()
    {
        return $this->belongsTo(CompanyProfile::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(CompanyProfile::class, 'parent_id');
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

    public function headers(): MorphToMany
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
