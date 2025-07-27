<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayContent extends Model
{
    use HasTenantScope, SoftDeletes;
    protected $fillable = [
        'barangay_profile_id',
        'content',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function barangayProfile()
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
            'content' => $this->content,
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : null,
            'updated_by' => $this->updatedBy ? $this->updatedBy->profile->fullName() : null,
            'deleted_by' => $this->deletedBy ? $this->deletedBy->profile->fullName() : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
