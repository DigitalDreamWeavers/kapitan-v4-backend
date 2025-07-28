<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayPosition extends Model
{
    use HasTenantScope, SoftDeletes;
    protected $fillable = [
        'barangay_profile_id',
        'name',
        'description',
        'enabled',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $casts = [
        'enabled' => 'boolean',
    ];

    public $searchFields = [];

    public $filterFields = [
        'id' => ':id',
    ];

    public $sortFields = [];

    public $rangeFields = [];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at ? $this->updated_at->diffForHumans() : null,
        ];

        return $arr;
    }

}
