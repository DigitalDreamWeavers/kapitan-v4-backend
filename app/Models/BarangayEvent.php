<?php

namespace App\Models;

use App\HasTenantScope;
use App\Observers\BarangayEventObserver as Observer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayEvent extends Model
{
    use Observer, HasTenantScope, SoftDeletes;
    protected $table = 'barangay_events';

    protected $fillable = [
        'barangay_profile_id',
        'name',
        'code',
        'description',
        'start_date',
        'end_date',
        'location',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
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
        return [
            'id' => $this->id,
            'barangay_profile_id' => $this->barangay_profile_id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'location' => $this->location,
            'created_by' => $this->createdBy ? $this->createdBy->toArray() : null,
            'updated_by' => $this->updatedBy ? $this->updatedBy->toArray() : null,
            'deleted_by' => $this->deletedBy ? $this->deletedBy->toArray() : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
