<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResidentAssistance extends Model
{
    use SoftDeletes, HasTenantScope;
    protected $fillable = [
        'resident_id',
        'barangay_profile_id',
        'description',
        'remarks',
        'date_received',
        'photo',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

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
            'resident_id' => $this->resident_id,
            'barangay_profile_id' => $this->barangay_profile_id,
            'description' => $this->description,
            'remarks' => $this->remarks,
            'date_received' => $this->date_received,
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'created_at' => $this->created_at ? $this->created_at->diffForHumans() : null,
            'updated_at' => $this->updated_at
                ? $this->updated_at->diffForHumans()
                : null,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->diffForHumans() : null,
        ];
    }
}
