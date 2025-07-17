<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayIdentificationTempateObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayIdentificationTempate extends Model
{
    use Observer, SoftDeletes, HasTenantScope;
    public $searchFields = [];
    protected $fillable = [
        'code',
        'barangay_profile_id',
        'constituent_type_id',
        'name',
        'description',
        'view',
        'options',
        'content',
        'approvals',
        'left_signature',
        'right_signature',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'RESIDENT',
        2 => 'ESTABLISHMENT',
        3 => 'LOT/BUILDING'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('admin-id-templates-related')):
            $arr['barangay'] = $this->profile->toArrayAdminIDTemplatesRelated();
            $arr['registered_domain'] = [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ];
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'constituent_type_id' => $this->constituent_type_id,
            'view' => $this->view
                ? json_decode($this->view)
                : null,
            'options' => $this->options
                ? json_decode($this->options)
                : null,
            'content' => $this->content
                ? json_decode($this->content)
                : null,
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'registered_domain' => $this->registered_domain,
        ];
    }

    public function toArrayAdminIDTemplatesEdit()
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'constituent_type_id' => $this->constituent_type_id,
            'view' => $this->view
                ? json_decode($this->view)
                : null,
            'options' => $this->options
                ? json_decode($this->options)
                : null,
            'content' => $this->content
                ? json_decode($this->content)
                : null,
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'barangay' => $this->profile->toArrayAdminIDTemplatesRelated(),
            'registered_domain' => $this->registered_domain,
        ];
    }

    public function toArrayAdminIDTemplatesRelated()
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'view' => $this->view
                ? json_decode($this->view)
                : null,
            'options' => $this->options
                ? json_decode($this->options)
                : null,
            'content' => $this->content
                ? json_decode($this->content)
                : null,
            'approvals' => $this->approvals
                ? json_decode($this->approvals)
                : null,
            'left_signature' => $this->left_signature
                ? env('CDN_URL', '') . '/storage/' . $this->left_signature
                : null,
            'right_signature' => $this->right_signature
                ? env('CDN_URL', '') . '/storage/' . $this->right_signature
                : null,
            'barangay' => $this->profile->toArrayAdminIDTemplatesRelated(),
            'registered_domain' => [
                'id' => $this->registered_domain,
                'name' => $this->registeredDomainOptions[$this->registered_domain]
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
