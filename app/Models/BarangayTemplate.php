<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayTemplateObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayTemplate extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'code',
        'barangay_profile_id',
        'constituent_type_id',
        'name',
        'description',
        'view',
        'options',
        'content',
        'inputs',
        'tables',
        'approvals',
        'header_border',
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
        'inputs' => 'json',
        'tables' => 'json',
        'approvals' => 'json'
    ];

    public $searchFields = [
        'name' => ':name',
        'barangayName' => 'profile:barangay_name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'constituentTypeId' => ':constituent_type_id'
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'NOT CONSTITUENT',
        2 => 'RESIDENT',
        3 => 'ESTABLISHMENT',
        4 => 'LOT/BUILDING'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function documents()
    {
        return $this->morphMany(BarangayDocument::class, 'template');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'code' => $this->code,
            'constituent_type' => [
                'id' => $this->constituent_type_id,
                'name' => $this->constituentTypes[$this->constituent_type_id]
            ],
            'name' => $this->name,
            'description' => $this->description,
            'view' => $this->view,
            'options' => $this->options,
            'content' => $this->content,
            'inputs' => $this->inputs,
            'tables' => $this->tables,
            'approvals' => $this->approvals,
            'header_border' => getDOAsset($this->header_border),
            'left_signature' => getDOAsset($this->left_signature),
            'right_signature' => getDOAsset($this->right_signature),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        return $arr;
    }
}
