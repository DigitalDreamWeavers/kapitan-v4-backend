<?php

namespace App\Http\Requests\BarangayCase;

use App\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Factory as ValidationFactory;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'case_filed_date' => ['required','date','date_format:Y-m-d'],
            'nature_of_case' => ['required', 'string'],
            'case_type' => ['required', 'string'],
            // 'case_status' => 'required|in:1,2,3,4,5',

            'complainant_type' => ['required','in:1,2'],
            'complainant_group_name' => ['required_if:complainant_type,2', 'string'],
            'complainant_first_name' => ['required_if:complainant_type,1', 'string'],
            'complainant_middle_name' => ['nullable', 'string'],
            'complainant_last_name' => ['required_if:complainant_type,1', 'string'],
            'complainant_address' => ['required', 'string'],
            'complainant_mobile_no' => ['required', new ValidPhoneNumber],

            'respondent_type' => ['required','in:1,2'],
            'respondent_group_name' => ['required_if:respondent_type,2', 'string'],
            'respondent_first_name' => ['required_if:respondent_type,1', 'string'],
            'respondent_middle_name' => ['nullable', 'string'],
            'respondent_last_name' => ['required_if:respondent_type,1', 'string'],
            'respondent_address' => ['required', 'string'],
            'respondent_mobile_no' => ['nullable', new ValidPhoneNumber],
            'narrative_of_case' => ['required', 'string'],
        ];
    }
}
