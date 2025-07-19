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
        $this->merge([
            'barangay_position' => json_decode($this->input('barangay_position'), true),
            'emergency_contact' => json_decode($this->input('emergency_contact'), true),
            'government_ids' => json_decode($this->input('government_ids'), true),
            'work_experiences' => json_decode($this->input('work_experiences'), true),
            'educational_attainment' => json_decode($this->input('educational_attainment'), true),
            'organizations' => json_decode($this->input('organizations'), true),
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
            'middle_name' => ['nullable', 'string', 'min:2', 'regex:/^(?![A-Z]\.?$).+$/i', 'max:255', new ExistingResident($this, $this->route('id'))],
            'last_name' => ['required', 'string', 'max:255', new ExistingResident($this, $this->route('id'))],
            'suffix' => ['nullable', 'string', 'max:10'],
            'gender' => ['required', 'integer', 'in:1,2'],
            'date_of_birth' => ['required', 'date', 'before:today', new ExistingResident($this, $this->route('id'))],
            'photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'contact_no' => ['required', 'string', 'max:15', new ValidPhoneNumber],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'is_voter' => ['nullable', 'boolean'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'purok' => ['nullable', 'integer', new PurokExists],
            'street' => ['nullable', 'integer', new StreetExists],

            // information
            'place_of_birth' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'civil_status' => ['required', 'integer', 'in:1,2,3,4,5,6'], // 1: Single, 2: Married, 3: Widowed, 4: Separated, 5: Divorced, 6: Others
            'left_thumbmark' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'right_thumbmark' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'signature' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'is_household' => ['required', 'boolean'],
            'resident_type' => ['required', 'string'],
            'citizenship' => ['nullable', 'string', 'max:50'],
            'religion' => ['nullable', 'string', 'max:50'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'pending' => ['nullable', 'string', 'max:50'],
            'organ_donor' => ['nullable', 'in:YES,NO'],
            'skills' => ['nullable', 'string'],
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
            'barangay_position.end_date' => ['required_with:barangay_position.position', 'date', 'after_or_equal:barangay_positions.start_date'],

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
            'emergency_contact' => ['required', 'array'], // { 'name', 'address', 'contact_no', 'relationship' }
            'emergency_contact.name' => ['required', 'string', 'max:255'],
            'emergency_contact.address' => ['required_with:emergency_contact.name', 'string', 'max:255'],
            'emergency_contact.relationship' => ['required_with:emergency_contact.name', 'string', 'max:255'],
            'emergency_contact.contact_no' => ['required_with:emergency_contact.name', 'string', 'max:15', new ValidPhoneNumber],
        ];
    }
}
