<?php

namespace App\Http\Requests\Resident;

use App\Rules\PurokExists;
use App\Rules\StreetExists;
use App\Rules\Resident\ExistingResident;
use App\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $workExperiences = json_decode($this->input('work_experiences'), true);
        if (is_array($workExperiences)) {
            $workExperiences = array_values(array_filter($workExperiences, function ($item) {
                // Filter out the 'errors' key if it exists
                $data = array_diff_key($item, ['errors' => '']);
                return !empty(array_filter($data, function ($value) {
                    // Consider it empty if it's null, empty string, or a boolean (defaults)
                    return $value !== null && $value !== '' && !is_bool($value);
                }));
            }));
            if (empty($workExperiences)) {
                $workExperiences = null;
            }
        }

        $educationalAttainment = json_decode($this->input('educational_attainment'), true);
        if (is_array($educationalAttainment)) {
            $educationalAttainment = array_values(array_filter($educationalAttainment, function ($item) {
                // Filter out the 'errors' key if it exists
                $data = array_diff_key($item, ['errors' => '']);
                return !empty(array_filter($data, function ($value) {
                    return $value !== null && $value !== '' && !is_bool($value);
                }));
            }));
            if (empty($educationalAttainment)) {
                $educationalAttainment = null;
            }
        }

        $barangayPosition = json_decode($this->input('barangay_position'), true);
        if (is_array($barangayPosition)) {
            if (empty(array_filter($barangayPosition, fn($v) => $v !== null && $v !== ''))) {
                $barangayPosition = null;
            }
        }

        $contactNo = $this->input('contact_no');
        if (empty($contactNo) || $contactNo === 'null' || $contactNo === 'undefined') {
            $contactNo = null;
        }

        $emergencyContact = json_decode($this->input('emergency_contact'), true);
        if (is_array($emergencyContact)) {
            if (empty(array_filter($emergencyContact, fn($v) => $v !== null && $v !== ''))) {
                $emergencyContact = null;
            }
        }

        // Ensure emergency contact phone is also nulled if empty inside the array
        if ($emergencyContact && empty($emergencyContact['contact_no'])) {
            $emergencyContact['contact_no'] = null;
        }

        $governmentIds = json_decode($this->input('government_ids'), true);
        if (is_array($governmentIds)) {
            // Recursively check if any leaf value is non-empty
            $checkFn = function ($item) use (&$checkFn) {
                foreach ($item as $v) {
                    if (is_array($v)) {
                        if ($checkFn($v)) return true;
                    } elseif ($v !== null && $v !== '') {
                        return true;
                    }
                }
                return false;
            };
            if (!$checkFn($governmentIds)) {
                $governmentIds = null;
            }
        }

        $this->merge([
            'barangay_position' => $barangayPosition,
            'emergency_contact' => $emergencyContact,
            'government_ids' => $governmentIds,
            'work_experiences' => $workExperiences,
            'educational_attainment' => $educationalAttainment,
            'organizations' => json_decode($this->input('organizations'), true),
            'gender' => in_array($this->input('gender'), [0, '0', null, 'null', 'undefined']) ? null : $this->input('gender'),
            'civil_status' => in_array($this->input('civil_status'), [0, '0', null, 'null', 'undefined']) ? null : $this->input('civil_status'),
            'residence_type' => in_array($this->input('residence_type'), ['null', 'undefined', '', null]) ? null : $this->input('residence_type'),
            'resident_type' => in_array($this->input('resident_type'), ['null', 'undefined', '', null]) ? null : $this->input('resident_type'),
            'contact_no' => $contactNo,
            'emergency_contact' => $emergencyContact,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255', new ExistingResident($this, $this->route('id'))],
            'middle_name' => ['nullable', 'string', 'max:255', new ExistingResident($this, $this->route('id'))],
            'last_name' => ['required', 'string', 'max:255', new ExistingResident($this, $this->route('id'))],
            'suffix' => ['nullable', 'string', 'max:10'],
            'gender' => ['nullable', 'integer', 'in:1,2'],
            'date_of_birth' => ['required', 'date', 'before:today', new ExistingResident($this, $this->route('id'))],
            'photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'contact_no' => ['nullable', 'string', 'max:15', new ValidPhoneNumber],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'is_voter' => ['nullable', 'boolean'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'purok' => ['nullable', 'integer', new PurokExists],
            'street' => ['nullable', 'integer', new StreetExists],

            // information
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'civil_status' => ['nullable', 'integer', 'in:1,2,3,4,5,6'], // 1: Single, 2: Married, 3: Widowed, 4: Separated, 5: Divorced, 6: Others
            'left_thumbmark' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'right_thumbmark' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'signature' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'is_household' => ['nullable', 'boolean'],
            'resident_type' => ['nullable', 'string'],
            'residence_type' => ['nullable', 'string', 'in:Village,Condominium'],
            'citizenship' => ['nullable', 'string', 'max:50'],
            'religion' => ['nullable', 'string', 'max:50'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'pending' => ['nullable', 'string', 'max:50'],
            'organ_donor' => ['nullable', 'in:YES,NO'],
            'health_history' => ['nullable', 'string'],
            'other_remarks' => ['nullable', 'string'],

            // organizations
            'organizations' => ['nullable', 'array'], // { 'name', 'selected' }
            'organizations.*.name' => ['required_with:organizations', 'string', 'max:255'],
            'organizations.*.selected' => ['required_with:organizations', 'boolean'],

            // Eligibility
            'eligibilities' => ['nullable', 'array'], // { 'name', 'date_taken' }
            'eligibilities.*.name' => ['required_with:eligibilities', 'string', 'max:255'],
            'eligibilities.*.date_taken' => ['required_with:eligibilities', 'date'],

            // government IDs
            'government_ids' => ['nullable', 'array'], // { 'gsis_sss_no', 'philhealth_no', 'pagibig_no', 'tin_no', 'voters_no', 'precinct_no' },

            'government_ids.gsis_sss_no.no' => ['nullable', 'string', 'max:50'],
            'government_ids.gsis_sss_no.expiry_date' => ['nullable'],

            'government_ids.philhealth_no.no' => ['nullable', 'string', 'max:50'],
            'government_ids.philhealth_no.expiry_date' => ['nullable'],

            'government_ids.pagibig_no.no' => ['nullable', 'string', 'max:50'],
            'government_ids.pagibig_no.expiry_date' => ['nullable'],

            'government_ids.tin_no.no' => ['nullable', 'string', 'max:50'],
            'government_ids.tin_no.expiry_date' => ['nullable'],

            'government_ids.voters_no.no' => ['nullable', 'string', 'max:50'],
            'government_ids.voters_no.expiry_date' => ['nullable', 'string', 'max:50'],

            'government_ids.pwd_id.no' => ['nullable', 'string', 'max:50'],
            'government_ids.pwd_id.expiry_date' => ['nullable', 'string', 'max:50'],

            'government_ids.senior_citizen_id' => ['nullable', 'string', 'max:50'],

            'government_ids.precinct_no' => ['nullable', 'string', 'max:50'],

            // barangay positions
            'barangay_position' => ['nullable', 'array'], // { 'position', 'start_date', 'end_date', 'currently_holding' }
            'barangay_position.position' => ['nullable', 'string', 'max:255'],
            'barangay_position.start_date' => ['required_with:barangay_position.position', 'date'],
            'barangay_position.end_date' => ['required_with:barangay_position.position', 'date', 'after_or_equal:barangay_position.start_date'],

            // educational attainment
            'educational_attainment' => ['nullable', 'array'], // { 'school', 'level', 'start_date', 'end_date', 'currently_studying', 'course' }
            'educational_attainment.*.school' => ['required_with:educational_attainment', 'string', 'max:255'],
            'educational_attainment.*.level' => ['required_with:educational_attainment', 'string', 'max:50'],
            'educational_attainment.*.start_date' => ['required_with:educational_attainment', 'digits:4'],
            'educational_attainment.*.end_date' => ['nullable', 'digits:4', 'gte:educational_attainment.*.start_date'],
            'educational_attainment.*.currently_studying' => ['required_with:educational_attainment', 'boolean'],
            'educational_attainment.*.course' => ['nullable', 'string', 'max:255'],

            // work experiences
            'work_experiences' => ['nullable', 'array'], // { 'company_name', 'position', 'start_date', 'end_date', 'currently_working' }
            'work_experiences.*.company_name' => ['required_with:work_experiences', 'string', 'max:255'],
            'work_experiences.*.position' => ['required_with:work_experiences', 'string', 'max:255'],
            'work_experiences.*.type_of_employment' => ['nullable', 'string', 'max:255'],
            'work_experiences.*.job_description' => ['nullable', 'string', 'max:255'],
            'work_experiences.*.start_date' => ['required_with:work_experiences', 'digits:4'],
            'work_experiences.*.currently_working' => ['required_with:work_experiences', 'boolean'],
            'work_experiences.*.end_date' => ['nullable', 'digits:4', 'gte:work_experiences.*.start_date'],

            // emergency contact
            'emergency_contact' => ['nullable', 'array'], // { 'name', 'address', 'contact_no', 'relationship' }
            'emergency_contact.name' => ['nullable', 'string', 'max:255'],
            'emergency_contact.address' => ['nullable', 'string', 'max:255'],
            'emergency_contact.contact_no' => ['nullable', 'string', 'max:15', new ValidPhoneNumber],
        ];
    }
}
