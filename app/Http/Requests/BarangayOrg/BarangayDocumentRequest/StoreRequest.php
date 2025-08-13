<?php

namespace App\Http\Requests\BarangayOrg\BarangayDocumentRequest;

use App\Models\BarangayTemplate;
use App\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'constituent_data' => json_decode($this->input('constituent_data'), true),
            'document_data' => json_decode($this->input('document_data'), true),
        ]);
    }

    public function getDocsData()
    {
        if ($this->input('template_id') === null) {
            throw new \Exception('Please select a document template');
        }
        $doc = BarangayTemplate::find($this->input('template_id'));
        if (!$doc) {
            throw new \Exception('Document template not found');
        }

        $validations[] = [];

        $inputs = $doc->inputs;

        // If it's a string, try to decode JSON
        if (is_string($inputs)) {
            $decoded = json_decode($inputs, true);
            $inputs = is_array($decoded) ? $decoded : [];
        }

        if ($doc->inputs) {
            foreach ($inputs as $input) {
                $validations[$input['key']] = ['nullable', 'string', 'max:255'];
            }
        }

        return $validations;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $dynamicRules = $this->getDocsData();

        return array_merge([

            'constituent' => ['required', 'in:1,2,3'], // 1: RESIDENT; 2: ESTABLISHMENT; 3: BUILDING

            // basic constituent data 1,2
            'constituent_data.contact_no' => ['required_if:constituent,1,2', 'string', new ValidPhoneNumber],

            // constituent data if 1
            'constituent_data' => ['required', 'array'],
            'constituent_data.first_name' => ['required_if:constituent,1', 'string'],
            'constituent_data.middle_name' => ['nullable', 'string', 'regex:/^(?![A-Z]\.?$).+$/i', 'max:255'],
            'constituent_data.last_name' => ['required_if:constituent,1', 'string'],
            'constituent_data.date_of_birth' => ['required_if:constituent,1', 'date'],
            'constituent_data.gender' => ['required_if:constituent,1', 'in:1,2'],
            'constituent_data.place_of_birth' => ['required_if:constituent,1', 'string', 'max:255'],
            'constituent_data.civil_status' => ['required_if:constituent,1', 'integer', 'in:1,2,3,4,5,6'],


            // basics of constituent data 2,3
            'constituent_data.owner_name' => ['required_if:constituent,2,3', 'string', 'max:255'],
            'constituent_data.owner_contact_no' => ['required_if:constituent,2,3', 'string', new ValidPhoneNumber],
            'constituent_data.owner_address' => ['required_if:constituent,2,3', 'string', 'max:255'],

            // constituent data if 2
            'constituent_data.name' => ['required_if:constituent,2', 'string', 'max:255'],
            'constituent_data.type' => ['required_if:constituent,2', 'string'],

            // constituent data if 3
            'constituent_data.classification' => ['required_if:constituent,3', 'integer', 'in:1,2,3,4'], // 1: Lot Only, 2: Building Only, 3: Lot And Building, 4: Other,
            'constituent_data.landmark_north' => ['nullable', 'string', 'max:255'],
            'constituent_data.landmark_south' => ['nullable', 'string', 'max:255'],
            'constituent_data.landmark_east' => ['nullable', 'string', 'max:255'],
            'constituent_data.landmark_west' => ['nullable', 'string', 'max:255'],
            'constituent_data.size' => [
                'required_if:constituent,3',
                'string',
                'max:50',
                'regex:/^\d+(\.\d+)?\s?(sqm|SQM|Sqm)$/'
            ],

            // document data
            'document_data' => ['nullable', 'array'],

            'template_id' => ['required', 'integer'],

        ], $dynamicRules);
    }
}
