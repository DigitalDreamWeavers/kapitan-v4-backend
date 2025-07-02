<?php

namespace App\Observers;

trait BarangayDocumentRequestsObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->barangayProfile->activities()->create([
                'description' => ' created a document request for ' . strtoupper($model->barangay
                    ->barangayDocument->name) . ' with purpose: ' . $model->purpose,
                'action' => 1,
                'data' => [
                    'barangay_document_id
                    ' => $model->barangay_document_id,
                    'resident_id' => $model->resident_id,
                    'purpose' => $model->purpose,
                    'is_approved' => $model->is_approved ? 'Approved' : 'Pending',
                    'created_at' => $model->created_at->toDateTimeString(),
                ],
            ]);
        });

        self::updated(
            function ($model) {
                $model->barangayProfile->activities()->create([
                    'description' => ' updated a document request for ' . strtoupper($model->barangay
                        ->barangayDocument->name) . ' with purpose: ' . $model->purpose,
                    'action' => 2,
                    'data' => $model->getChanges(),
                ]);
            }
        );

        self::deleted(function ($model) {
            $model->barangayProfile->activities()->create([
                'description' => ' deleted a document request for ' . strtoupper($model->barangay
                    ->barangayDocument->name) . ' with purpose: ' . $model->purpose,
                'action' => 3,
                'data' => [
                    'barangay_document_id
                    ' => $model->barangay_document_id,
                    'resident_id' => $model->resident_id,
                    'purpose' => $model->purpose,
                    'is_approved' => $model->is_approved ? 'Approved' : 'Pending',
                    'created_at' => $model->created_at->toDateTimeString(),
                ],
            ]);
        });
    }
}
