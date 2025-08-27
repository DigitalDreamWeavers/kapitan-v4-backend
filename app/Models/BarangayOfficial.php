<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayOfficialOberserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayOfficial extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'barangay_profile_id',
        'barangay_id',
        'position_id',
        'code',
        'name',
        'prefix',
        'photo',
        'start_term',
        'end_term',
        'signature',
        'committees',
        'order_no',
        'show_certificate',
        'show_certificate_photo',
        'show_certificate_position',
        'show_certificate_committees',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    public $searchFields = [];

    protected $casts = [
        'show_certificate' => 'boolean',
        'show_certificate_photo' => 'boolean',
        'show_certificate_position' => 'boolean',
        'show_certificate_committees' => 'boolean',
        'committees' => 'array',
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'orderNo' => ':order_no',
        'created' => ':created_at',
    ];

    public $rangeFields = [];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function barangay()
    {
        return $this->belongsTo(Barangay::class, 'barangay_id');
    }

    public function position()
    {
        return $this->belongsTo(BarangayPosition::class, 'position_id');
    }

    public function currentOfficials()
    {
        return $this->where('start_term', tenant()->start_term)
            ->where('end_term', tenant()->end_term);
    }

    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => $this->position,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'photo' => $this->photo
                ? getDOAsset($this->photo)
                : null,
            'signature' => $this->signature
                ? getDOAsset($this->signature)
                : null,
            'committees' => $this->committees,
            'order_no' => $this->order_no,
            'show_certificate' => $this->show_certificate,
            'show_certificate_photo' => $this->show_certificate_photo,
            'show_certificate_position' => $this->show_certificate_position,
            'show_certificate_committees' => $this->show_certificate_committees,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        return $arr;
    }
}
