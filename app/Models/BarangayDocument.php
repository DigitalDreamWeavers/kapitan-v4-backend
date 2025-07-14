<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayDocumentObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayDocument extends Model
{
    use Observer, SoftDeletes, HasTenantScope;
    protected $fillable = [
        'code',
        'barangay_profile_id',
        'constituent_type_id',
        'constituent_id',
        'constituent_type',
        'template_id',
        'template_type',
        'view',
        'options',
        'content',
        'inputs',
        'tables',
        'approvals',
        'left_signature',
        'right_signature',
        'left_signature_substitute',
        'right_signature_substitute',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'view' => 'json',
        'options' => 'json',
        'content' => 'json',
        'inputs' => 'json',
        'tables' => 'json',
        'approvals' => 'json',
    ];
    public $searchFields = [
        'documentCode' => ':code'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'constituentType' => ':constituent_type',
        'constituentId' => ':constituent_id',
        'templateType' => ':template_type',
        'templateId' => ':template_id',
        'constituentTypeId' => ':constituent_type_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'NOT CONSTITUENT',
        2 => 'RESIDENT',
        3 => 'ESTABLISHMENT',
        4 => 'LOT/BUILDING'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function constituent()
    {
        return $this->morphTo();
    }

    public function template()
    {
        return $this->morphTo();
    }

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function expirationDate()
    {
        $content = $this->content
            ? json_decode($this->content)
            : null;

        return property_exists($content, 'expiration_date')
            ? $content->expiration_date
            : null;
    }

    public function issuanceDate()
    {
        $content = $this->content
            ? json_decode($this->content)
            : null;

        return property_exists($content, 'issuance_date')
            ? $content->issuance_date
            : null;
    }
}
