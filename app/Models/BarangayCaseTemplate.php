<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayCaseTemplateObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayCaseTemplate extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'code',
        'barangay_profile_id',
        'case_level',
        'name',
        'description',
        'view',
        'options',
        'content',
        'inputs',
        'tables',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'view' => 'json',
        'options' => 'json',
        'content' => 'json',
        'inputs' => 'json',
        'tables' => 'json',
    ];
    
    public $searchFields = [
        'name' => ':name',
        'barangayName' => 'profile:barangay_name'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'caseLevel' => ':case_level'
    ];

    public $sortFields = [
        'name' => ':name',
        'orderNo' => ':order_no',
        'created' => ':created_at',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('admin-case-templates-related')):
            $arr['barangay'] = $this->profile->toArrayAdminCaseTemplatesRelated();
        endif;

        if (request()->has('my-barangay-case-templates-related')):
            $arr['barangay'] = $this->profile->toArrayMyBarangayCaseTemplatesRelated();
        endif;

        return $arr;
    }

    public function toArrayAdminCaseTemplatesRelated()
    {
        return [
            'code' => $this->code,
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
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
            'inputs' => $this->inputs
                ? json_decode($this->inputs)
                : [],
            'tables' => $this->tables
                ? json_decode($this->tables)
                : [],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayAdminCaseTemplatesRelated(),
        ];
    }

    public function toArrayMyBarangayCaseTemplatesRelated()
    {
        return [
            'code' => $this->code,
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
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
            'inputs' => $this->inputs
                ? json_decode($this->inputs)
                : [],
            'tables' => $this->tables
                ? json_decode($this->tables)
                : [],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'barangay' => $this->profile->toArrayMyBarangayCaseTemplatesRelated(),
        ];
    }

    public function toArrayEdit()
    {
        return [
            'order_no' => $this->order_no,
            'case_level' => $this->case_level,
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
            'inputs' => $this->inputs
                ? json_decode($this->inputs)
                : [],
            'tables' => $this->tables
                ? json_decode($this->tables)
                : [],
        ];
    }

    public function toArrayCaseTemplateRelated()
    {
        return [
            'case_level' => $this->case_level,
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
            'inputs' => $this->inputs
                ? json_decode($this->inputs)
                : [],
            'tables' => $this->tables
                ? json_decode($this->tables)
                : [],
        ];
    }
}
