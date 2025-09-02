<?php

namespace App\Models;

use App\Models\City;
use App\HasTenantScope;
use App\Models\Barangay;
use App\Models\Province;
use Illuminate\Support\Carbon;
use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\ResidentObserver as Observer;

class Resident extends Model
{
    use SoftDeletes, HasTenantScope;

    protected $fillable = [
        'code',
        'province_id',
        'city_id',
        'barangay_id',
        'barangay_purok_id',
        'barangay_street_id',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'suffix',
        'gender',
        'photo',
        'contact_no',
        'email',
        'house_number',
        'address',
        'is_voter',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_voter' => 'boolean',
    ];

    public $searchFields = [
        'firstName' => ':first_name',
        'middleName' => ':middle_name',
        'lastName' => ':last_name',
        'code' => ':code'
    ];

    public $filterFields = [
        'brgyId' => ':barangay_id',
        'gender' => ':gender',
        'isHousehold' => ':is_household',
        'purokId' => ':barangay_purok_id',
        'streetId' => ':barangay_street_id',
        'civilStatus' => ':civil_status',
        'registeredDomain' => ':registered_domain'
    ];

    public $sortFields = [
        'firstName' => ':first_name',
        'lastName' => ':last_name',
        'created' => ':created_at',
        'dateRegistered' => ':date_registered'
    ];

    public $rangeFields = [
        'dateRegistered' => ':date_registered'
    ];

    public $genders = [
        1 => 'MALE',
        2 => 'FEMALE'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public $linkCaseStatuses = [
        0 => 'PENDING',
        1 => 'CONFIRMED',
        2 => 'MISMATCH'
    ];

    public $reportFieldOptions = [
        'date_of_birth' => [
            'name' => 'DATE OF BIRTH',
            'field' => 'date_of_birth'
        ],
        'gender' => [
            'name' => 'GENDER',
            'field' => 'gender'
        ],
        'address' => [
            'name' => 'ADDRESS',
            'field' => 'address'
        ],
        'barangay_purok_id' => [
            'name' => 'PUROK',
            'field' => 'barangay_purok_id'
        ],
        'barangay_street_id' => [
            'name' => 'STREET',
            'field' => 'barangay_street_id'
        ],
        'civil_status' => [
            'name' => 'CIVIL STATUS',
            'field' => 'civil_status'
        ],
        'is_household' => [
            'name' => 'HEAD OF HOUSEHOLD',
            'field' => 'is_household'
        ],
        'place_of_birth' => [
            'name' => 'PLACE OF BIRTH',
            'field' => 'place_of_birth'
        ],
        'resident_type' => [
            'name' => 'TYPE OF RESIDENT',
            'field' => 'resident_type'
        ],
        'precinct_no' => [
            'name' => 'PRECINCT NO.',
            'field' => 'precinct_no'
        ],
        'citizenship' => [
            'name' => 'CITIZENSHIP',
            'field' => 'citizenship'
        ],
        'blood_type' => [
            'name' => 'BLOOD TYPE',
            'field' => 'blood_type'
        ],
        'contact_no' => [
            'name' => 'CONTACT NO.',
            'field' => 'contact_no'
        ],
        'work_status' => [
            'name' => 'EMPLOYMENT STATUS',
            'field' => 'work_status'
        ],
        'primary_education' => [
            'name' => 'PRIMARY EDUCATION',
            'field' => 'primary_education'
        ],
        'secondary_education' => [
            'name' => 'SECONDARY EDUCATION',
            'field' => 'secondary_education'
        ],
        'tertiary_education' => [
            'name' => 'TERTIARY EDUCATION',
            'field' => 'tertiary_education'
        ],
        'other_education' => [
            'name' => 'OTHER EDUCATION',
            'field' => 'other_education'
        ],
        'age' => [
            'name' => 'AGE',
            'field' => 'date_of_birth'
        ],
        'email' => [
            'name' => 'EMAIL',
            'field' => 'email'
        ],
    ];

    public function latestTransaction()
    {
        // Fetch latest from both relationships
        $latestDocument = $this->documents()->latest()->first();
        $latestID = $this->identifications()->latest()->first();
        $latestAttachment = $this->attachments()->latest()->first();

        // Combine both, sort, and return the latest
        $all = collect([$latestDocument, $latestID, $latestAttachment])->filter();

        return $all->sortByDesc(fn($item) => $item->created_at)->first();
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

    public function identifications()
    {
        return $this->morphMany(BarangayIdentification::class, 'constituent');
    }

    public function relatives()
    {
        return $this->hasMany(ResidentRelative::class);
    }

    public function relatedRelatives()
    {
        return $this->hasMany(ResidentRelative::class, 'related_resident_id');
    }

    public function smsCredits()
    {
        return $this->hasMany(SmsCredit::class);
    }

    public function attachments()
    {
        return $this->morphMany(BarangayAttachment::class, 'module');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function information()
    {
        return $this->hasOne(ResidentInformation::class, 'resident_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function pets()
    {
        return $this->hasMany(Pet::class);
    }

    public function assistances()
    {
        return $this->hasMany(ResidentAssistance::class, 'resident_id');
    }

    public function cases()
    {
        $confirmed = ResidentCase::where('resident_id', $this->id)->get()
            ->map(function ($case) {
                return [
                    'id' => $case->barangay_case_id,
                    'type' => $case->barangay_case_type,
                    'is_confirmed' => $case->is_confirmed,
                ];
            })
            ->toArray();

        $luponCases = $this->luponCases()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($case) use ($confirmed) {
                $linkStatus = 0;

                $match = collect($confirmed)->first(function ($c) use ($case) {
                    return $c['id'] == $case->id && $c['type'] == BarangayCase::class;
                });

                if ($match) {
                    $linkStatus = $match['is_confirmed'] == 1 ? 1 : 2;
                }

                return [
                    ...$case->toArray(),
                    'link_status' => [
                        'id' => $linkStatus,
                        'name' => $this->linkCaseStatuses[$linkStatus]
                    ],
                ];
            });

        $blotterCases = $this->blotterCases()
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($case) use ($confirmed) {
                $linkStatus = 0;

                $match = collect($confirmed)->first(function ($c) use ($case) {
                    return $c['id'] == $case->id && $c['type'] == BarangayBlotter::class;
                });

                if ($match) {
                    $linkStatus = $match['is_confirmed'] == 1 ? 1 : 2;
                }

                return [
                    ...$case->toArray(),
                    'link_status' => [
                        'id' => $linkStatus,
                        'name' => $this->linkCaseStatuses[$linkStatus]
                    ],
                ];
            });

        return collect()
            ->merge($luponCases)
            ->merge($blotterCases)
            ->sortByDesc('created_at')
            ->values();
    }


    public function luponCases()
    {
        return BarangayCase::withoutGlobalScope(TenantScope::class)
            ->where(function ($query) {
                $query->where('complainant_first_name', $this->first_name)
                    ->where('complainant_last_name', $this->last_name);

                // Optional middle name match
                if ($this->middle_name) {
                    $query->where(function ($subquery) {
                        $subquery->whereNull('complainant_middle_name')
                            ->orWhere('complainant_middle_name', $this->middle_name);
                    });
                }
            })
            ->orWhere(function ($query) {
                $query->where('respondent_first_name', $this->first_name)
                    ->where('respondent_last_name', $this->last_name);

                if ($this->middle_name) {
                    $query->where(function ($subquery) {
                        $subquery->whereNull('respondent_middle_name')
                            ->orWhere('respondent_middle_name', $this->middle_name);
                    });
                }
            });
    }

    public function blotterCases()
    {
        return BarangayBlotter::withoutGlobalScope(TenantScope::class)
            ->where(function ($query) {
                $query->where('complainant_first_name', $this->first_name)
                    ->where('complainant_last_name', $this->last_name);

                // Optional middle name match
                if ($this->middle_name) {
                    $query->where(function ($subquery) {
                        $subquery->whereNull('complainant_middle_name')
                            ->orWhere('complainant_middle_name', $this->middle_name);
                    });
                }
            })
            ->orWhere(function ($query) {
                $query->where('respondent_first_name', $this->first_name)
                    ->where('respondent_last_name', $this->last_name);

                if ($this->middle_name) {
                    $query->where(function ($subquery) {
                        $subquery->whereNull('respondent_middle_name')
                            ->orWhere('respondent_middle_name', $this->middle_name);
                    });
                }
            });
    }

    public function outsideRecords()
    {
        return Resident::withoutGlobalScope(TenantScope::class)
            ->where('first_name', $this->first_name)
            ->where('last_name', $this->last_name)
            ->whereDate('date_of_birth', $this->date_of_birth)
            ->where('barangay_id', '!=', $this->barangay_id)
            ->get();
    }
    public function confirmedCases()
    {
        return $this->hasMany(ResidentCase::class, 'resident_id');
    }
    public function fullName($format = 'L, F S M')
    {
        switch ($format):

            case 'L, F S M':
                return $this->last_name . ', ' . $this->first_name . ($this->suffix ? ' ' . $this->suffix : '') . ($this->middle_name ? ' ' . $this->middle_name : '');

            case 'F M L S':
                return $this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name . ($this->suffix ? ' ' . $this->suffix : '');

            case 'L, F S MI':
                return $this->last_name . ', ' . $this->first_name . ($this->suffix ? ' ' . $this->suffix : '') . ($this->middle_name ? (' ' . $this->middle_name[0] . '.') : '');

            default:
                return $this->last_name . ', ' . $this->first_name . ($this->suffix ? ' ' . $this->suffix : '') . ($this->middle_name ? ' ' . $this->middle_name : '');
        endswitch;
    }

    public function age()
    {
        return (new Carbon($this->date_of_birth))->age;
    }

    public function otherBarangayRecord()
    {
        $model = new self;

        $checkings = $model->where('first_name', $this->first_name)
            ->where('last_name', $this->last_name)
            ->where('date_of_birth', $this->date_of_birth)
            ->where('barangay_id', '!=', $this->barangay_id)
            ->get();

        return $checkings;
    }

    public function otherBarangayRecordCount()
    {
        $model = new self;

        $count = $model->where('first_name', $this->first_name)
            ->where('last_name', $this->last_name)
            ->where('date_of_birth', $this->date_of_birth)
            ->where('barangay_id', '!=', $this->barangay_id)
            ->count();

        return $count;
    }


    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'code' => $this->code,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'suffix' => $this->suffix,
            'full_name' => $this->fullName(),
            'gender' => [
                'id' => $this->gender,
                'name' => $this->genders[$this->gender]
            ],
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'purok' => $this->purok,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'address' => $this->address,
            'date_of_birth' => $this->date_of_birth,
            'age' => $this->age(),
            'contact_no' => $this->contact_no,
            'email' => $this->email,
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'information' => $this->information,
            'created_by' => $this->createdBy ? $this->createdBy : null,
            'updated_by' => $this->updatedBy ? $this->updatedBy : null,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        return $arr;
    }
}
