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

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => $this->position,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
        ];

        if (request()->has('admin-barangays-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
        endif;

        if (request()->has('my-barangay-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
        endif;

        if (request()->has('document-options')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
        endif;

        if (request()->has('documents-related')):
            $arr['id'] = $this->id;
            $arr['order_no'] = $this->order_no;
            $arr['committees'] = $this->committees
                ? explode('~', $this->committees)
                : [];
            $arr['show_certificate'] = $this->show_certificate;
            $arr['show_certificate_photo'] = $this->show_certificate_photo;
            $arr['show_certificate_position'] = $this->show_certificate_position;
            $arr['show_certificate_committees'] = $this->show_certificate_committees;
        endif;

        if (request()->has('my-barangay-options')):
            $arr['id'] = $this->id;
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
        endif;

        if (request()->has('admin-template-options')):
            $arr['id'] = $this->id;
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
        endif;

        if (request()->has('admin-invoice-options')):
            $arr['id'] = $this->id;
        endif;

        if (request()->has('admin-id-template-options')):
            $arr['id'] = $this->id;
            $arr['signature'] = $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '';
        endif;

        if (request()->has('admin-barangay-options')):
            $arr['id'] = $this->id;
        endif;

        if (request()->has('admin-case-template-options')):
            $arr['id'] = $this->id;
        endif;

        if (request()->has('case-options')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayAdminBarangaysRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => $this->position,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'committees' => $this->committees
                ? explode('~', $this->committees)
                : [],
            'signature' => $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '',
            'show_certificate' => $this->show_certificate,
            'show_certificate_photo' => $this->show_certificate_photo,
            'show_certificate_position' => $this->show_certificate_position,
            'show_certificate_committees' => $this->show_certificate_committees
        ];
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'prefix' => $this->prefix,
            'position' => $this->position,
            'photo' => $this->photo
                ? env('CDN_URL', '') . '/storage/' . $this->photo
                : '',
            'committees' => $this->committees
                ? explode('~', $this->committees)
                : [],
            'signature' => $this->signature
                ? env('CDN_URL', '') . '/storage/' . $this->signature
                : '',
            'show_certificate' => $this->show_certificate,
            'show_certificate_photo' => $this->show_certificate_photo,
            'show_certificate_position' => $this->show_certificate_position,
            'show_certificate_committees' => $this->show_certificate_committees
        ];
    }
}
