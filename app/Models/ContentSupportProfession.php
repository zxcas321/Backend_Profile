<?php

namespace App\Models;

use App\Services\SqidsService;
use App\Traits\LogUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentSupportProfession extends Model
{
    use SoftDeletes, LogUser;

    protected $fillable = [
        'lang',
        'title',
        'description',
        'owned_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'is_deleted' => 'boolean'
        ];
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $id = (new SqidsService())->decode($value);
        return $this->where('id', $id)->firstOrFail();
    }
}
