<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BuildingObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class Building extends Model
{
    use Observer, SoftDeletes, HasTenantScope;

    protected $fillable = [
        'code',
        'province_id',
        'city_id',
        'barangay_id',
        'barangay_purok_id',
        'barangay_street_id',
        'classification',
        'house_number',
        'address',
        'latitude',
        'longitude',
        'landmark_north',
        'landmark_south',
        'landmark_east',
        'landmark_west',
        'size',
        'owner_name',
        'owner_contact_no',
        'owner_email',
        'owner_address',
        'owner_photo',
        'created_by',
        'updated_by',
        'deleted_by',
    ];


    public $searchFields = [
        'ownerName' => ':owner_name',
    ];

    public $filterFields = [
        'brgyId' => ':barangay_id',
        'registeredDomain' => ':registered_domain'
    ];

    public $sortFields = [
        'ownerName' => ':owner_name',
        'created' => ':created_at',
        'dateRegistered' => ':date_registered'
    ];

    public $rangeFields = [
        'dateRegistered' => ':date_registered'
    ];

    public $classifications = [
        1 => 'LOT ONLY',
        2 => 'BUILDING ONLY',
        3 => 'LOT AND BUILDING',
        4 => 'OTHER',
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function latestTransaction()
    {
        $latestDocument = $this->documents()->latest()->first();
        $latestID = $this->attachments()->latest()->first();

        return collect([$latestDocument, $latestID])
            ->filter() // remove nulls
            ->sortByDesc(fn($item) => $item->created_at)
            ->first();
    }

    public function barangayProfile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_id', 'barangay_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'prov_code');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_code');
    }

    public function barangay()
    {
        return $this->belongsTo(Barangay::class, 'barangay_id');
    }

    public function purok()
    {
        return $this->belongsTo(BarangayPurok::class, 'barangay_purok_id');
    }

    public function street()
    {
        return $this->belongsTo(BarangayStreet::class, 'barangay_street_id');
    }

    public function documents()
    {
        return $this->morphMany(BarangayDocument::class, 'constituent');
    }

    public function attachments()
    {
        return $this->morphMany(BarangayAttachment::class, 'module');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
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
            'classification' => $this->classification,
            'house_number' => $this->house_number,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'landmark_north' => $this->landmark_north,
            'landmark_south' => $this->landmark_south,
            'landmark_east' => $this->landmark_east,
            'landmark_west' => $this->landmark_west,
            'size' => $this->size,
            'owner_name' => $this->owner_name,
            'owner_contact_no' => $this->owner_contact_no,
            'owner_email' => $this->owner_email,
            'owner_address' => $this->owner_address,
            'owner_photo' => $this->owner_photo ? asset($this->owner_photo) : null,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'deleted_by' => $this->deleted_by,
        ];

        return $arr;
    }
}
