<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait UserObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function ($model) {
            $model->update([
                'deleted_by' => auth()->user()->id,
            ]);
        });
    }
}

