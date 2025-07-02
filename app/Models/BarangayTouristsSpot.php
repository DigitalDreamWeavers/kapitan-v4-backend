<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayTouristsSpotObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayTouristsSpot extends Model
{
    use Observer, HasTenantScope, SoftDeletes;
    protected $table = 'barangay_tourists_spots';

    protected $fillable = [
        'barangay_profile_id',
        'name',
        'code',
        'description',
        'location',
        'photos',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'photos' => 'array',
    ];
}
