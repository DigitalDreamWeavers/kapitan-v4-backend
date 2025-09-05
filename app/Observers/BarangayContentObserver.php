<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;

trait BarangayContentObserver
{
    public static function boot()
    {
        parent::boot();

        // self::deleting(function ($model) {
        //     if (request()->has('document-deletion')):

        //         $model->slug()->update([
        //             'full' => 'DELETED',
        //             'code' => 'DELETED',
        //             'name' => 'DELETED',
        //             'deleted_at' => now(),
        //             'updated_by' => 1
        //         ]);

        //         $model->update([
        //             'code' => 'DELETED',
        //             'updated_by' => 1
        //         ]);
        //     endif;
        // });

        self::created(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->barangayProfile->code . ' web contents.',
                    'action' => 1,
                    'data' => $model
                ])
            );
        });

        self::updated(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . $model->barangayProfile->code . ' web contents.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted a web content.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
