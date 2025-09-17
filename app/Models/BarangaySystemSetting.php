<?php

namespace App\Models;

use App\HasTenantScope;
use App\Models\SystemSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangaySystemSetting extends Model
{
    use SoftDeletes, HasTenantScope;
    protected $fillable = [
        'barangay_profile_id',
        'sms_settings',
        'ai_settings',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'sms_settings' => 'json',
        'ai_settings' => 'json'
    ];

    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'created' => ':created_at'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'sms_settings' => $this->sms_settings,
            'ai_settings' => $this->ai_settings,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];

        return $arr;
    }
}
