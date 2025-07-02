<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait ProfileObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function ($model) {
            $model->update([
                'deleted_by' => auth()->user()->id,
            ]);
        });

        self::created(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->barangayProfile->activities()->save(
                $activityRepository->new([
                    'description' => ' added new account.',
                    'action' => 1,
                    'data' => [
                        'full_name' => $model->fullName(),
                        'barangay_position' => $model->user->role->name,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->barangayProfile->activities()->save(
                $activityRepository->new([
                    'description' => ' updated account.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->barangayProfile->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted account.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
