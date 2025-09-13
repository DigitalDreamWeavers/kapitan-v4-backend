<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\EstablishmentObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class Establishment extends Model
{
    use Observer, SoftDeletes, HasTenantScope;

    protected $fillable = [
        'code',
        'province_id',
        'city_id',
        'barangay_id',
        'barangay_purok_id',
        'barangay_street_id',
        'name',
        'type',
        'contact_no',
        'email',
        'house_number',
        'address',
        'latitude',
        'longitude',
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
        'name' => ':name',
        'type' => ':type',
        'ownerName' => ':owner_name',
        'address' => ':address',
    ];

    public $filterFields = [
        'brgyId' => ':barangay_id',
        'registeredDomain' => ':registered_domain'
    ];

    public $sortFields = [
        'name' => ':name',
        'ownerName' => ':owner_name',
        'created' => ':created_at',
        'dateRegistered' => ':date_registered',
    ];

    public $rangeFields = [
        'dateRegistered' => ':date_registered'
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

    public function businessType()
    {
        return $this->belongsTo(BarangayBusinessType::class, 'type');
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
            'name' => $this->name,
            'type' => $this->type,
            'contact_no' => $this->contact_no,
            'email' => $this->email,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'house_number' => $this->house_number,
            'address' => $this->address,
            'owner_name' => $this->owner_name,
            'owner_contact_no' => $this->owner_contact_no,
            'owner_email' => $this->owner_email,
            'owner_address' => $this->owner_address,
            'owner_photo' => $this->owner_photo ? asset($this->owner_photo) : null,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null
        ];

        return $arr;
    }
}
