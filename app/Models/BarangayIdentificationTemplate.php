<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayIdentificationTempateObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayIdentificationTemplate extends Model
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

    protected $casts = [
        'view' => 'array',
        'options' => 'array',
        'content' => 'array',
        'approvals' => 'array',
        'left_signature' => 'string',
        'right_signature' => 'string',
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
        return [
            'id' => $this->id,
            'code' => $this->code,
            'constituent_type_id' => $this->constituent_type_id,
            'name' => $this->name,
            'description' => $this->description,
            'view' => $this->view,
            'options' => $this->options,
            'content' => $this->content,
            'approvals' => $this->approvals,
            'left_signature' => $this->left_signature,
            'right_signature' => $this->right_signature,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
        ];
    }
}
