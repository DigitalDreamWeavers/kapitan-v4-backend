<?php

namespace App\Http\Requests\BarangayIdentificationTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Factory as ValidationFactory;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $this->merge([
            'options' => json_decode($this->input('options'), true),
            'view' => json_decode($this->input('view'), true),
        ]);
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function ($attribute, $value, $parameters, $validator) {
            $data = $validator->getData();

            $barangay = tenant();

            $checking = $barangay->identificationTemplates()->where('name', $data['name'])->when(
                $this->route('id'),
                function ($query) {
                    return $query->where('id', '!=', $this->route('id'));
                }
            )->first();

            if ($checking)
                return false;

            return true;
        });
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'constituent_type_id' => ['required', 'in:1,2,3'],
            'name' => ['required', 'string', 'max:255', 'unique_name'],
            'description' => ['nullable', 'string'],

            'view' => ['required', 'array'],
            "view.index" => ['required', 'string'],
            "view.header" => ['required', 'string'],
            "view.front" => ['required', 'string'],
            "view.back" => ['required', 'string'],
            "view.title_background_color" => ['required', 'string'],

            // Options
            'options' => ['required', 'array'],
            'options.with_barangay_id' => ['required', 'boolean'],
            'options.with_qr_code' => ['required', 'boolean'],
            'options.with_res_cert_no' => ['required', 'boolean'],
            'options.with_issuance_date' => ['required', 'boolean'],
            'options.with_expiration_date' => ['required', 'boolean'],
            'options.with_applicant_photo' => ['required', 'boolean'],
            'options.with_applicant_signature' => ['required', 'boolean'],
            'options.with_approval' => ['required', 'boolean'],

            // Options expiration date
            'options.expiration_date' => ['nullable', 'array'],
            'options.expiration_date.default' => ['nullable', 'string'],
            'options.expiration_date.specific' => ['nullable', 'string'],
            'options.expiration_date.months' => ['nullable', 'string'],

            // // Content
            // 'content' => ['nullable'],
            // 'content.title' => ['required', 'string'],
            // 'con'

            // Approvals 
            'approvals' => ['required', 'array'],
            'approvals.name' => ['required_if:options.with_approval,1'],
            'approvals.position' => ['required_if:options.with_approval,1'],
            'approvals.signature' => ['required_if:options.with_approval,1', 'image', 'mimes:jpeg,png,jpg'],

            'left_signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg'],
            'right_signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg'],
        ];
    }
}
