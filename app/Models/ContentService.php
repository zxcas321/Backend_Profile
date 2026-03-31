<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentService extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'content_service';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'category',
        'parent_id',
        'title',
        'lang',
        'description'
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(ContentHeader::class, 'contentable');
    }

    public function scopeLang($query, string $lang)
    {
        return $query->where('lang', $lang);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
}
