<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayCaseSettingObserver as Observer;
class BarangayCaseSetting extends Model
{
    use HasTenantScope, Observer;
    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'created' => ':created_at'
    ];

    protected $fillable = [
        'barangay_profile_id',
        'case_prefix',
        'header_border',
        'punong_barangay_name',
        'punong_barangay_position',
        'barangay_secretary_name',
        'barangay_secretary_position',
        'lupon_chairman_name',
        'lupon_chairman_position',
        'lupon_secretary_name',
        'lupon_secretary_position',
        'pangkat_chairman_name',
        'pangkat_chairman_position',
        'pangkat_secretary_name',
        'pangkat_secretary_position',
        'pangkat_member_name',
        'pangkat_member_position',
        'warrant_officer_name',
        'warrant_officer_position',
        'mediator_documents', // JSON data
        'conciliator_documents', // JSON data
        'cba_documents', // JSON data
        'report_documents', // JSON data
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'mediator_documents' => 'array',
        'conciliator_documents' => 'array',
        'cba_documents' => 'array',
        'report_documents' => 'array'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function toArray()
    {
        $arr = [
            'case_prefix' => $this->case_prefix,
            'header_border' => $this->header_border ? asset('/storage/' . $this->header_border) : null, 
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
            'mediator_documents' => $this->mediator_documents,
            'conciliator_documents' => $this->conciliator_documents,
            'cba_documents' => $this->cba_documents,
            'report_documents' => $this->report_documents,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        return $arr;
    }
}
