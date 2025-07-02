<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\BarangayCaseOfficerObserver as Observer;

class BarangayCaseOfficer extends Model
{
    use Observer, HasTenantScope, SoftDeletes;
    protected $fillable = [
        'code',
        'barangay_profile_id',
        'name',
        'description',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public $searchFields = [
        'name' => ':name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
    ];

    public $sortFields = [
        'orderNo' => ':order_no',
        'created' => ':created_at',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
