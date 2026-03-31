<?php

namespace App\Models;

use App\Facades\Sqids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class CompanyGovernances extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'content_company_governances';

    protected $fillable = [
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'lang',
        'title',
        'description',
    ];

    protected $appends = ['header_id'];

    public function getHeaderIdAttribute()
    {
        return $this->header->first()?->id ?? null;
    }

    public function header(): MorphToMany
    {
        return $this->morphToMany(ContentHeader::class, 'contentable');
    }
}
