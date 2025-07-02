<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\BarangayInvoiceSettingObserver as Observer;

class BarangayInvoiceSetting extends Model
{
    use Observer, HasTenantScope, SoftDeletes;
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
            'domain_hosting' => $this->domain_hosting,
            'branding_sms' => $this->branding_sms,
            'regular_sms' => $this->regular_sms,
            'virtual_storage' => $this->virtual_storage,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'domain_hosting' => $this->domain_hosting,
            'branding_sms' => $this->branding_sms,
            'regular_sms' => $this->regular_sms,
            'virtual_storage' => $this->virtual_storage,
            'show_left_representative' => $this->show_left_representative,
            'left_representative_name' => $this->left_representative_name,
            'left_representative_position' => $this->left_representative_position,
            'show_right_representative' => $this->show_right_representative,
            'right_representative_name' => $this->right_representative_name,
            'right_representative_position' => $this->right_representative_position,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
