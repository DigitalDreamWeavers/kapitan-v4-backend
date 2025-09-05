<?php

namespace App\Observers;

trait BarangayDocumentRequestsObserver
{
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->barangayProfile->activities()->create([
                'description' => ' created a document request',
                'action' => 1,
                'data' => [
                    'barangay_document_id' => $model->barangay_document_id,
                    'constituent_data' => $model->constituent_data,
                    'document_data' => $model->document_data,
                    'status' => $model->statusTypes[$model->status],
                    'created_at' => $model->created_at->toDateTimeString(),
                ],
            ]);
        });

        self::updated(
            function ($model) {
                $model->barangayProfile->activities()->create([
                    'description' => ' updated a document request',
                    'action' => 2,
                    'data' => $model->getChanges(),
                ]);
            }
        );

        self::deleted(function ($model) {
            $model->barangayProfile->activities()->create([
                'description' => ' deleted a document request',
                'action' => 3,
                'data' => $model->getOriginal(),
            ]);
        });
    }
}
