<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\BarangayDocumentRequestsObserver as Observer;

class BarangayDocumentRequests extends Model
{
    use Observer, SoftDeletes, HasTenantScope;

    protected $fillable = [
        'barangay_profile_id',
        'constituent',
        'constituent_data',
        'document_data',
        'template_id',
        'status',
        'reviewed_at',
        'path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'constituent_data' => 'json',
        'document_data' => 'json',
    ];

    public $searchFields = [
        'purpose' => ':purpose',
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'documentId' => 'slug:barangay_document_id',
    ];

    public $sortFields = [
        'created' => ':created_at',
        'updated' => ':updated_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
        'updated' => ':updated_at',
    ];

    public $constituentTypes = [
        1 => 'RESIDENT',
        2 => 'ESTABLISHMENT',
        3 => 'BUILDING',
    ];

    public $statusTypes = [
        0 => 'PENDING',
        1 => 'APPROVED',
        2 => 'REJECTED',
        3 => 'COMPLETED',
    ];

    public function barangayProfile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function purok()
    {
        return $this->belongsTo(BarangayPurok::class, 'barangay_purok_id');
    }

    public function street()
    {
        return $this->belongsTo(BarangayStreet::class, 'barangay_street_id');
    }

    public function document()
    {
        return $this->belongsTo(BarangayDocument::class, 'template_id');
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class, 'resident_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function template()
    {
        return $this->belongsTo(BarangayTemplate::class, 'template_id');
    }
    
    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'barangay_profile_id' => $this->barangay_profile_id,
            'constituent' => $this->constituent,
            'constituent_data' => $this->constituent_data,
            'document_data' => $this->document_data,
            'template_id' => $this->template_id,
            'status' => $this->status,
            'reviewed_at' => $this->reviewed_at,
            'created_by' => $this->createdBy ? $this->createdBy->toArray() : null,
            'updated_by' => $this->updatedBy ? $this->updatedBy->toArray() : null,
            'deleted_by' => $this->deletedBy ? $this->deletedBy->toArray() : null,
            'path' => $this->path ? getDOAsset($this->path) : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];

        return $arr;
    }
}
