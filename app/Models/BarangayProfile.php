<?php

namespace App\Models;

use App\HasTenantScope;
use App\Models\City;
use App\Models\Activity;
use App\Models\Barangay;
use App\Models\Province;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\CurrentTenantScope;

class BarangayProfile extends Model
{
    use HasTenantScope;
    protected $connection = 'mysql';

    protected $fillable = [
        'code',
        'province_id',
        'city_id',
        'barangay_id',
        'email',
        'imap_key',
        'address',
        'contact_no',
        'tagline',
        'barangay_logo',
        'city_logo',
        'path',
        'start_term',
        'end_term',
        'server_capacity',
        'photo_consumption',
        'record_consumption',
        'document_consumption',
        'external_document_consumption',
        'last_consumption_updated_at',
        'sms_credits',
        'ai_credits',
        'map_credits',
        'call_credits',
        'status',
        'kabataan_sms_credit',
        'kabataan_logo',
        'is_activated',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'prov_code');
    }

    public function smsTransactionHistories()
    {
        return $this->hasMany(SmsTransactionHistory::class, 'barangay_id', 'barangay_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_code');
    }

    public function barangay()
    {
        return $this->belongsTo(Barangay::class, 'barangay_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function officials()
    {
        return $this->hasMany(BarangayOfficial::class, 'barangay_profile_id');
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class, 'barangay_profile_id');
    }

    public function puroks()
    {
        return $this->hasMany(BarangayPurok::class, 'barangay_profile_id');
    }

    public function streets()
    {
        return $this->hasMany(BarangayStreet::class, 'barangay_profile_id');
    }

    public function residents()
    {
        return $this->hasMany(Resident::class, 'barangay_id', 'barangay_id');
    }

    public function establishments()
    {
        return $this->hasMany(Establishment::class, 'barangay_id', 'barangay_id');
    }

    public function buildings()
    {
        return $this->hasMany(Building::class, 'barangay_id', 'barangay_id');
    }

    public function documents()
    {
        return $this->hasMany(BarangayDocument::class, 'barangay_profile_id');
    }

    public function luponCases()
    {
        return $this->hasMany(BarangayCase::class, 'barangay_profile_id');
    }

    public function blotterCases()
    {
        return $this->hasMany(BarangayBlotter::class, 'barangay_profile_id');
    }

    public function templates()
    {
        return $this->hasMany(BarangayTemplate::class, 'barangay_profile_id');
    }

    public function caseTemplates()
    {
        return $this->hasMany(BarangayCaseTemplate::class, 'barangay_profile_id');
    }

    public function caseDocuments()
    {
        return $this->hasMany(BarangayCaseDocument::class, 'barangay_profile_id');
    }

    public function identificationTemplates()
    {
        return $this->hasMany(BarangayIdentificationTemplate::class, 'barangay_profile_id');
    }

    public function identifications()
    {
        return $this->hasMany(BarangayIdentification::class, 'barangay_profile_id');
    }

    public function caseSetting()
    {
        return $this->hasOne(BarangayCaseSetting::class, 'barangay_profile_id');
    }

    public function events()
    {
        return $this->hasMany(BarangayEvent::class, 'barangay_profile_id');
    }

    public function personnels()
    {
        return $this->hasMany(BarangayPersonnel::class, 'barangay_profile_id');
    }

    public function positions()
    {
        return $this->hasMany(BarangayPosition::class, 'barangay_profile_id');
    }

    public function roles()
    {
        return $this->hasMany(Role::class, 'barangay_profile_id');
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class, 'barangay_profile_id');
    }

    public function publicDocuments()
    {
        return $this->hasMany(File::class, 'barangay_profile_id')
            ->whereNull('owner_id')
            ->where(function ($query) {
                $query->where('mime_type', '!=', 'image/jpeg')
                    ->where('mime_type', '!=', 'image/png');
            });
    }

    public function publicPhotos()
    {
        return $this->hasMany(File::class, 'barangay_profile_id')
            ->whereNull('owner_id')
            ->where(function ($query) {
                $query->where('mime_type', 'image/jpeg')
                    ->orWhere('mime_type', 'image/png');
            });
    }

    public function externalFiles()
    {
        return $this->hasMany(File::class, 'barangay_profile_id')
            ->whereNotNull('owner_id');
    }

    public function casts()
    {
        return [
            'is_activated' => 'boolean',
        ];
    }

    public function caseMembers()
    {
        return $this->hasMany(BarangayCaseMember::class, 'barangay_profile_id');
    }

    public function caseOfficers()
    {
        return $this->hasMany(BarangayCaseOfficer::class, 'barangay_profile_id');
    }

    public function currentOfficials()
    {
        return $this->hasMany(BarangayOfficial::class, 'barangay_profile_id')
            ->where('start_term', $this->start_term)
            ->where('end_term', $this->end_term);
    }

    public function systemSetting()
    {
        return $this->hasOne(BarangaySystemSetting::class, 'barangay_profile_id');
    }

    public function aiTransactions()
    {
        return $this->hasMany(BarangayAiTransaction::class, 'barangay_profile_id');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'province' => $this->province,
            'city_id' => $this->city,
            'barangay_id' => $this->barangay,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'tagline' => $this->tagline,
            'barangay_logo' => getDOAsset($this->barangay_logo),
            'city_logo' => getDOAsset($this->city_logo),
            'path' => $this->path,
            'server_capacity' => $this->server_capacity,
            'photo_consumption' => $this->photo_consumption,
            'record_consumption' => $this->record_consumption,
            'document_consumption' => $this->document_consumption,
            'external_document_consumption' => $this->external_document_consumption,
            'last_consumption_updated_at' => $this->last_consumption_updated_at,
            'sms_credits' => $this->sms_credits,
            'ai_credits' => $this->ai_credits ?? 0.00,
            'map_credits' => $this->map_credits ?? 0.00,
            'call_credits' => $this->call_credits ?? 0.00,
            'status' => $this->status,
            'kabataan_sms_credit' => $this->kabataan_sms_credit ?? 0.00,
            'kabataan_logo' => $this->kabataan_logo ?? null,
            'is_activated' => $this->is_activated,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'deleted_by' => $this->deleted_by,
        ];
    }
}
