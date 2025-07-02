<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;


trait BarangayProfileObserver
{

    public static function boot()
    {
        parent::boot();

        self::deleting(function ($model) {
            if (request()->has('admin-barangay-deletion')):

                $model->update([
                    'code' => 'DELETED',
                    'updated_by' => 1
                ]);

                // $model->smsSetting->delete();
            endif;
        });

        self::created(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->code . '.',
                    'action' => 1,
                    'data' => [
                        'province' => $model->province->name,
                        'city' => $model->city->name,
                        'barangay' => $model->barangay->name,
                        'start_term' => $model->start_term,
                        'end_term' => $model->end_term,
                        'address' => $model->address,
                        'contact_no' => $model->contact_no,
                        'tagline' => $model->tagline,
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . $model->code . '.',
                    'action' => 2,
                    'data' => $model->getChanges()
                ])
            );
        });

        self::deleted(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->code . '.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
