<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostCategories extends Model
{
    use SoftDeletes, Hasfactory;

    protected $table = 'post_categories';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'lang',
        'title',
    ];

    public function child()
    {
        return $this->hasMany(Posts::class, 'post_category_id');
    }
}
