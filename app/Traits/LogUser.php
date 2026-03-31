<?php

namespace App\Traits;

trait LogUser
{
    public static function bootLogUser(): void
    {
        static::creating(function ($model) {
            if (empty($model->created_by)) {
                $model->owned_id = request()->header('X-User-ID', null);
                $model->created_by = request()->header('X-Username', 'system');
            }
        });

        static::updating(function ($model) {
            if (empty($model->updated_by)) {
                $model->updated_by = request()->header('X-Username', 'system');
            }
        });

        static::deleting(function ($model) {
            if (empty($model->deleted_by)) {
                if ($model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'is_deleted')) {
                    $model->is_deleted = true;
                }
                $model->deleted_by = request()->header('X-Username', 'system');
                $model->save();
            }
        });
    }
}
