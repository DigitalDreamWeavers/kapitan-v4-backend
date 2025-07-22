<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayIdentification extends Model
{
    use SoftDeletes, HasTenantScope;

    protected $fillable = [
        'code',
        'barangay_profile_id',
        'constituent_type_id',
        'constituent_type',
        'constituent_id',
        'template_type',
        'template_id',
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
        'view' => 'json',
        'options' => 'json',
        'content' => 'json',
        'approvals' => 'json',
    ];

    public $searchFields = [
        'documentCode' => ':code',
        'templateName' => 'template:name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'constituentType' => ':constituent_type',
        'constituentId' => ':constituent_id',
        'templateType' => ':template_type',
        'templateId' => ':template_id',
        'constituentTypeId' => ':constituent_type_id',
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'RESIDENT',
        2 => 'ESTABLISHMENT',
        3 => 'LOT/BUILDING'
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
        $expirationDate = now();

        $options = $this->options
            ? $this->options
            : null;

        if ($options):
            if ($options->expiration_date->default === 'months'):
                $expirationDate = now()->addMonths($options->expiration_date->months)->format('M d, Y');
            elseif ($options->expiration_date->default === 'specific'):
                $expirationDate = (new \Carbon\Carbon($options->expiration_date->specific))->format('M d, Y');
            else:
                $expirationDate = now()->addMonths(12)->format('M d, Y');
            endif;
        endif;

        return $expirationDate;
    }

    public function issuanceDate()
    {
        $content = $this->content
            ? $this->content
            : null;

        return property_exists($content, 'issuance_date')
            ? $content->issuance_date
            : null;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'barangay_profile_id' => $this->barangay_profile_id,
            'constituent_type_id' => $this->constituent_type_id,
            'constituent_type' => $this->constituent_type,
            'constituent_id' => $this->constituent_id,
            'template_type' => $this->template_type,
            'template_id' => $this->template_id,
            'view' => $this->view,
            'options' => $this->options,
            'content' => $this->content,
            'approvals' => $this->approvals,
            'left_signature' => $this->left_signature,
            'right_signature' => $this->right_signature,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'deleted_by' => $this->deleted_by,
        ];
    }
}
