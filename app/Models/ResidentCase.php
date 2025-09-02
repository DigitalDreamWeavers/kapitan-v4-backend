<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResidentCase extends Model
{
    protected $fillable = [
        'resident_id',
        'barangay_case_id',
        'barangay_case_type',
        'is_confirmed',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'is_confirmed' => 'boolean',
    ];

    public $searchFields = [];

    public $filterFields = [
        'residentCode' => 'slug:resident_id'
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function case()
    {
        return $this->morphTo('barangay_case');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'is_confirmed' => $this->is_confirmed,
            'barangay_case_id' => $this->barangay_case_id,
            'barangay_case_type' => $this->barangay_case_type,
            'resident' => $this->resident,
            'case' => $this->case,
            'created_at' => $this->created_at ? $this->created_at->diffForHumans() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->diffForHumans() : null,
        ];
    }
}
