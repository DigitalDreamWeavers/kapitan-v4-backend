<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayStreetObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayStreet extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'code',
        'barangay_profile_id',
        'name',
        'created_by',
        'updated_by',
        'deleted_by',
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
        $arr = [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
        ];

        return $arr;
    }
}
