<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayCaseDocumentObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayCaseDocument extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'code',
        'barangay_profile_id',
        'barangay_case_id',
        'case_level',
        'name',
        'view',
        'options',
        'content',
        'inputs',
        'tables',
        'committees',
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
        'committees' => 'json',
    ];

    public $searchFields = [
        'name' => ':name',
        'caseLevel' => ':case_level',
    ];

    public $filterFields = [
        'caseCode' => 'slug:barangay_case_id',
        'caseLevel' => ':case_level',
    ];

    public $sortFields = [
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'created' => ':created_at',
    ];

    public function case()
    {
        return $this->belongsTo(BarangayCase::class, 'barangay_case_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'code' => $this->code,
            'barangay_profile_id' => $this->barangay_profile_id,
            'barangay_case_id' => $this->barangay_case_id,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'view' => $this->view,
            'options' => $this->options,
            'content' => $this->content,
            'inputs' => $this->inputs,
            'tables' => $this->tables,
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : null,
            'created_at' => $this->created_at ? $this->created_at->diffForHumans() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->diffForHumans() : null,
        ];

        return $arr;
    }


}
