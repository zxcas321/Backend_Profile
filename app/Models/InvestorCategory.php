<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvestorCategory extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'investor_categories';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'parent_id',
        'lang',
        'title',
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
        return $this->children()->with('childrenRecursive', 'investors');
    }

    public function investors()
    {
        return $this->hasMany(Investor::class, 'investor_category_id');
    }
}
