<?php

namespace App\Observers;

use App\Http\Repositories\Base\ActivityRepository;
use App\Models\Resident;

trait ResidentObserver
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function ($model) {

            $model->resident->update([
                'deleted_by' => auth()->user()->id,
            ]);

            $model->update([
                'deleted_by' => auth()->user()->id,
            ]);
            // if (request()->has('resident-deletion')):

            //     $model->relatives()->delete();

            //     $model->relatedRelatives()->delete();
            // endif;
        });

        self::created(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->resident->activities()->save(
                $activityRepository->new([
                    'description' => ' created ' . $model->resident->code . '.',
                    'action' => 1,
                    'data' => [
                        'date_registered' => $model->resident->created_at->toDateTimeString(),
                        'province' => $model->resident->province->name,
                        'city' => $model->resident->city->name,
                        'barangay' => $model->resident->barangay->name,
                        'purok' => $model->resident->barangay_purok_id
                            ? $model->resident->purok->name
                            : 'NOT INDICATED',
                        'street' => $model->resident->barangay_street_id
                            ? $model->resident->street->name
                            : 'NOT INDICATED',
                        'first_name' => $model->resident->first_name,
                        'middle_name' => $model->resident->middle_name,
                        'last_name' => $model->resident->last_name,
                        'gender' => isset($model->resident->genders[$model->resident->gender]) ? $model->resident->genders[$model->resident->gender] : null,
                        'contact_no' => $model->resident->contact_no,
                        'email' => $model->resident->email,
                        'address' => $model->resident->address,
                        'place_of_birth' => $model->place_of_birth,
                        'date_of_birth' => $model->resident->date_of_birth,
                        'civil_status' => isset($model->civilStatuses[$model->civil_status])
                            ? $model->civilStatuses[$model->civil_status]
                            : null,
                        'citizenship' => $model->citizenship,
                        'religion' => $model->religion,
                        'eligibility' => $model->eligibilities,
                        'blood_type' => $model->blood_type,
                        'health_history' => $model->health_history,
                        'skills' => $model->skills,
                        'pending' => $model->pending,
                        'emergency_contact_name' => data_get($model->emergency_contact, 'name'),
                        'emergency_contact_address' => data_get($model->emergency_contact, 'address'),
                        'emergency_contact_no' => data_get($model->emergency_contact, 'contact_no'),
                        'precinct_no' => data_get($model->government_ids, 'precinct_no') ?: 'NOT INDICATED',
                        'is_household' => $model->is_household ? 'YES' : 'NO',
                        'created_at' => $model->created_at->toDateTimeString()
                    ]
                ])
            );
        });

        self::updated(function ($model) {
            $activityRepository = new ActivityRepository;

            $changes = array_merge(
                $model->resident->getChanges(),
                $model->getChanges()
            );

            $model->resident->activities()->save(
                $activityRepository->new([
                    'description' => ' updated ' . $model->resident->code . '.',
                    'action' => 2,
                    'data' => $changes
                ])
            );
        });


        self::deleted(function ($model) {
            $activityRepository = new ActivityRepository;

            $model->resident->activities()->save(
                $activityRepository->new([
                    'description' => ' deleted ' . $model->resident->code . '.',
                    'action' => 3,
                    'data' => null
                ])
            );
        });
    }
}
