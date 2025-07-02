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
        'photos',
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
}
