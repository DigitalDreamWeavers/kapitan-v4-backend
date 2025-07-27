<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayPersonnel extends Model
{
    use HasTenantScope, SoftDeletes;
    protected $fillable = [
        'barangay_profile_id',
        'code',
        'position_id',
        'name',
        'email',
        'contact_no',
        'address',
        'photo',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function position()
    {
        return $this->belongsTo(BarangayPosition::class, 'position_id');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position_id ? $this->position : null,
            'contact_number' => $this->contact_number,
            'email' => $this->email,
            'photo' => $this->photo,
            'is_active' => $this->is_active,
        ];
    }
}
