<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayPersonnel extends Model
{
    use HasTenantScope, SoftDeletes;

    protected $table = 'barangay_personnels';
    
    protected $fillable = [
        'barangay_profile_id',
        'code',
        'position_id',
        'name',
        'email',
        'contact_no',
        'address',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'photo',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $genders = [
        1 => 'MALE',
        2 => 'FEMALE'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function position()
    {
        return $this->belongsTo(BarangayPosition::class, 'position_id');
    }

    public function identifications()
    {
        return $this->morphMany(BarangayIdentification::class, 'constituent');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position_id ? $this->position : null,
            'place_of_birth' => $this->place_of_birth,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender ? [
                'id' => $this->gender,
                'name' => $this->genders[$this->gender]
            ] : null,
            'contact_no' => $this->contact_no,
            'address' => $this->address,
            'email' => $this->email,
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'is_active' => $this->is_active,
        ];
    }
}
