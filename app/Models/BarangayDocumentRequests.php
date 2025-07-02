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
        'barangay_purok_id',
        'barangay_street_id',
        'barangay_document_id',
        'resident_id',
        'purpose',
        'is_approved',
        'approved_at',
        'rejected_at',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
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
        return $this->belongsTo(BarangayDocument::class, 'barangay_document_id');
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

    public function toArray()
    {
        $arr = [
            'purpose' => $this->purpose,
            'is_approved' => $this->is_approved,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
        ];

        if (request()->has('document-requests-related')) {
            $arr['id'] = $this->id;
            $arr['barangay_profile'] = $this->barangayProfile;
            $arr['purok'] = $this->purok;
            $arr['street'] = $this->street;
            $arr['document'] = $this->document;
            $arr['resident'] = $this->resident;
            $arr['created_by'] = $this->createdBy ? $this->createdBy
            ->account : null;
            $arr['updated_by'] = $this->updatedBy ? $this->updatedBy
            ->account : null;
            $arr['deleted_by'] = $this->deletedBy ? $this->deletedBy
            ->account : null;
        }
        
        return $arr;
    }
}
