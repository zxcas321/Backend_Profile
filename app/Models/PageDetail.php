<?php

namespace App\Models;

use App\Facades\Sqids;
use App\Traits\LogUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageDetail extends Model
{
    use HasFactory, SoftDeletes, LogUser;
    protected $table = 'page_details';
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
        'lang',
        'title',
        'subtitle',
        'page_id',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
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
}
