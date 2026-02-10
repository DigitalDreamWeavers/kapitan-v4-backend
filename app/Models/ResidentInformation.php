<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\ResidentObserver as Observer;

class ResidentInformation extends Model
{
    use SoftDeletes, Observer;

    protected $table = 'residents_information';

    protected $fillable = [
        'resident_id',
        'place_of_birth',
        'latitude',
        'longitude',
        'civil_status',
        'left_thumbmark',
        'right_thumbmark',
        'signature',
        'is_household',
        'resident_type',
        'residence_type',
        'citizenship',
        'religion',
        'eligibilities',
        'other_remarks',
        'organizations',
        'blood_type',
        'health_history',
        'skills',
        'pending',
        'government_ids',
        'organ_donor',
        'educational_attainment',
        'work_experiences',
        'barangay_position',
        'emergency_contact',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'work_experiences' => 'array', // { 'company_name', 'position', 'start_date', 'end_date', 'currently_working' }
        'educational_attainment' => 'array', // { 'school', 'level', 'start_date', 'end_date', 'currently_studying', 'course' }
        'barangay_position' => 'json', // { 'position', 'start_date', 'end_date' }
        'emergency_contact' => 'json', // { 'name', 'address', 'contact_no', 'relationship' }
        'government_ids' => 'json', // { 'gsis_sss_no', 'philhealth_no', 'pagibig_no', 'tin_no', 'voters_no', 'precinct_no' }
        'eligibilities' => 'array', // { 'name', 'date_taken' }
        'organizations' => 'array', // { 'name', 'selected' }
        'is_household' => 'boolean',
        'is_voter' => 'boolean',
    ];

    public $civilStatuses = [
        1 => 'SINGLE',
        2 => 'MARRIED',
        3 => 'DIVORCED',
        4 => 'SEPARATED',
        5 => 'WIDOWED',
        6 => 'OTHERS'
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class, 'resident_id');
    }

    public function toArray()
    {
        return [
            'place_of_birth' => $this->place_of_birth,
            'civil_status' => $this->civil_status ? $this->civilStatuses[$this->civil_status] : 'N/A',
            'left_thumbmark' => $this->left_thumbmark ? getDOAsset($this->left_thumbmark) : null,
            'right_thumbmark' => $this->right_thumbmark ? getDOAsset($this->right_thumbmark) : null,
            'signature' => $this->signature ? getDOAsset($this->signature) : null,
            'is_household' => $this->is_household,
            'resident_type' => $this->resident_type,
            'residence_type' => $this->residence_type,
            'citizenship' => $this->citizenship,
            'religion' => $this->religion,
            'eligibilities' => $this->eligibilities,
            'blood_type' => $this->blood_type,
            'health_history' => $this->health_history,
            'skills' => $this->skills,
            'pending' => $this->pending,
            'government_ids' => $this->government_ids,
            'organ_donor' => $this->organ_donor,
            'educational_attainment' => $this->educational_attainment,
            'work_experiences' => $this->work_experiences,
            'barangay_positions' => $this->barangay_positions,
            'emergency_contact' => $this->emergency_contact,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'deleted_by' => $this->deleted_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at ? $this->updated_at : $this->updated_at,
        ];
    }
}
