<?php

namespace App\Http\Requests\BarangayTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Factory as ValidationFactory;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function prepareForValidation()
    {
        $this->merge([
            'approvals' => json_decode($this->input('approvals'), true),
            'tables' => json_decode($this->input('tables'), true),
            'options' => json_decode($this->input('options'), true),
            'content' => json_decode($this->input('content'), true),
            'view' => json_decode($this->input('view'), true),
            'inputs' => json_decode($this->input('inputs'), true),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function ($attribute, $value, $parameters, $validator) {
            $data = $validator->getData();

            $barangay = tenant();

            $checking = $barangay->templates()->where('name', $data['name'])->when(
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
    public function rules()
    {
        return [
            'constituent_type_id' => 'required|in:1,2,3,4',
            'name' => 'required|unique_name',
            'description' => 'nullable',
            'view.index' => 'required',
            'view.header' => 'required',
            'view.sidebar' => 'required',
            'view.content' => 'required',
            'view.footer' => 'required',
            'content.title' => 'required',
            'content.salutation' => 'nullable',
            'content.body' => 'required',
            'options.with_barangay_id' => 'required|in:0,1',
            'options.with_control_no' => 'required|in:0,1',
            'options.with_res_cert_no' => 'required|in:0,1',
            'options.with_or_no' => 'required|in:0,1',
            'options.with_ctc_no' => 'required|in:0,1',
            'options.with_ctc_date' => 'required|in:0,1',
            'options.with_issuance_date' => 'required|in:0,1',
            'options.with_expiration_date' => 'required|in:0,1',
            'options.with_applicant_photo' => 'required|in:0,1',
            'options.with_applicant_signature' => 'required|in:0,1',
            'options.with_left_thumbmark' => 'required|in:0,1',
            'options.with_right_thumbmark' => 'required|in:0,1',
            'options.with_left_approval' => 'required|in:0,1',
            'options.with_right_approval' => 'required|in:0,1',
            'inputs' => 'nullable|array',
            'tables' => 'nullable|array',
            'approvals.left_approval.label' => 'required_if:options.with_left_approval,1',
            'approvals.left_approval.name' => 'required_if:options.with_left_approval,1',
            'approvals.left_approval.position' => 'required_if:options.with_left_approval,1',
            'approvals.right_approval.label' => 'required_if:options.with_right_approval,1',
            'approvals.right_approval.name' => 'required_if:options.with_right_approval,1',
            'approvals.right_approval.position' => 'required_if:options.with_right_approval,1',
            'left_signature' => 'required_if:options.with_left_approval_signature,1',
            'right_signature' => 'required_if:options.with_right_approval_signature,1',
        ];
    }

    public function messages()
    {
        return [
            'constituent_type_id.required' => 'Type of constituent is required.',
            'constituent_type_id.in' => 'Type of constituent accepts valid values only.',
            'name.required' => 'Name of document is required.',
            'name.unique_name' => 'Name of document already exists.',
            'view.index.required' => 'View of document is required.',
            'view.header.required' => 'View of document is required.',
            'view.sidebar.required' => 'View of document is required.',
            'view.content.required' => 'View of document is required.',
            'view.footer.required' => 'View of document is required.',
            'content.title.required' => 'Title is required.',
            'content.salutation.required' => 'Salutation is required.',
            'content.body.required' => 'Body is required.',
            'options.with_barangay_id.required' => 'Document setting is required.',
            'options.with_barangay_id.in' => 'Document setting accepts valid value only.',
            'options.with_control_no.required' => 'Document setting is required.',
            'options.with_control_no.in' => 'Document setting accepts valid value only.',
            'options.with_res_cert_no.required' => 'Applicant setting is required.',
            'options.with_res_cert_no.in' => 'Applicant setting accepts valid value only.',
            'options.with_or_no.required' => 'Document setting is required.',
            'options.with_or_no.in' => 'Document setting accepts valid value only.',
            'options.with_ctc_no.required' => 'Document setting is required.',
            'options.with_ctc_no.in' => 'Document setting accepts valid value only.',
            'options.with_ctc_date.required' => 'Document setting is required.',
            'options.with_ctc_date.in' => 'Document setting accepts valid value only.',
            'options.with_issuance_date.required' => 'Document setting is required.',
            'options.with_issuance_date.in' => 'Document setting accepts valid value only.',
            'options.with_expiration_date.required' => 'Document setting is required.',
            'options.with_expiration_date.in' => 'Document setting accepts valid value only.',
            'options.with_applicant_photo.required' => 'Applicant setting is required.',
            'options.with_applicant_photo.in' => 'Applicant setting accepts valid value only.',
            'options.with_applicant_signature.required' => 'Applicant signature is required.',
            'options.with_applicant_signature.in' => 'Applicant signature accepts valid value only.',
            'options.with_left_thumbmark.required' => 'Applicant setting is required.',
            'options.with_left_thumbmark.in' => 'Applicant setting accepts valid value only.',
            'options.with_right_thumbmark.required' => 'Applicant setting is required.',
            'options.with_right_thumbmark.in' => 'Applicant setting accepts valid value only.',
            'options.with_left_approval.required' => 'Attested by approval is required.',
            'options.with_left_approval.in' => 'Attested by approval accepts valid value only.',
            'options.with_right_approval.required' => 'Approved by approval is required.',
            'options.with_right_approval.in' => 'Approved by approval accepts valid value only.',
            'inputs.array' => 'Word or phrase inputs accepts array format only.',
            'tables.array' => 'Table inputs accepts array format only.',
        ];
    }
}
