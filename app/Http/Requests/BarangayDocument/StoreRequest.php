<?php

namespace App\Http\Requests\BarangayDocument;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'constituent_id' => 'required_unless:constituent_type_id,1|nullable|exists:residents,id',
            'template_id' => 'required|exists:barangay_templates,id',
            'constituent_type_id' => 'required|in:1,2,3,4',

            'view.header' => 'required',
            'view.sidebar' => 'required',
            'view.content' => 'required',
            'view.footer' => 'required',

            'content.title' => 'required',
            'content.salutation' => 'nullable',
            'content.body' => 'required',

            'content.barangay_id' => 'required_if:options.with_barangay_id,1',
            // 'content.control_no' => 'required_if:options.with_control_no,1',
            'content.or_no' => 'required_if:options.with_or_no,1',
            'content.issuance_date' => 'required_if:options.with_issuance_date,1',
            'content.expiration_date' => 'required_if:options.with_expiration_date,1',

            'content.res_cert_no' => 'required_if:options.with_res_cert_no,1',
            'content.ctc_no' => 'required_if:options.with_ctc_no,1',
            'content.ctc_date' => 'required_if:options.with_ctc_date,1',

            'options.with_barangay_id' => 'required|in:0,1',
            'options.with_control_no' => 'required|in:0,1',
            'options.with_qr_code' => 'required|in:0,1',
            'options.with_or_no' => 'required|in:0,1',
            'options.with_issuance_date' => 'required|in:0,1',
            'options.with_expiration_date' => 'required|in:0,1',

            'options.with_res_cert_no' => 'required|in:0,1',
            'options.with_ctc_no' => 'required|in:0,1',
            'options.with_ctc_date' => 'required|in:0,1',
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
        ];
    }
}
