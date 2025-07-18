<?php

namespace App\Http\Requests\BarangayIdentificationTemplate;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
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
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            // View
            'view' => ['required', 'array'],
            'view.index' => ['required', 'string'],
            'view.header' => ['required', 'string'],
            'view.footer' => ['required', 'string'],

            // Front view
            'view.front' => ['required', 'array'],
            'view.front.html' => ['required', 'string'],
            'view.front.bg_image' => ['nullable', 'string'],

            // Back view
            'view.back' => ['required', 'array'],
            'view.back.html' => ['required', 'string'],
            'view.back.bg_image' => ['nullable', 'string'],

            // Options
            'options' => ['required', 'array'],
            'options.with_barangay_id' => ['required', 'boolean'],
            'options.with_control_no' => ['required', 'boolean'],
            'options.with_qr_code' => ['required', 'boolean'],
            'options.with_res_cert_no' => ['required', 'boolean'],
            'options.with_or_no' => ['required', 'boolean'],
            'options.with_ctc_no' => ['nullable', 'boolean'],
            'options.with_ctc_date' => ['nullable', 'boolean'],
            'options.with_issuance_date' => ['nullable', 'boolean'],
            'options.with_expiration_date' => ['nullable', 'boolean'],
            'options.with_applicant_photo' => ['nullable', 'boolean'],
            'options.with_applicant_signature' => ['nullable', 'boolean'],
            'options.with_left_thumbmark' => ['nullable', 'boolean'],
            'options.with_right_thumbmark' => ['nullable', 'boolean'],
            'options.with_left_approval' => ['nullable', 'boolean'],
            'options.with_left_approval_signature' => ['nullable', 'boolean'],
            'options.with_left_approval_substitute' => ['nullable', 'boolean'],
            'options.with_left_approval_substitute_signature' => ['nullable', 'boolean'],
            'options.with_right_approval' => ['nullable', 'boolean'],
            'options.with_right_approval_signature' => ['nullable', 'boolean'],
            'options.with_right_approval_substitute' => ['nullable', 'boolean'],
            'options.with_right_approval_substitute_signature' => ['nullable', 'boolean'],

            // Options expiration date
            'options.expiration_date' => ['nullable', 'string'],
            'options.expiration_date.default' => ['nullable', 'string'],
            'options.expiration_date.specific' => ['nullable', 'string'],
            'options.expiration_date.months' => ['nullable', 'string'],

            // // Content
            // 'content' => ['nullable'],
            // 'content.title' => ['required', 'string'],
            // 'con'

            // Approvals 
            'approvals' => ['required', 'array'],
            'approvals.left_approval' => ['required_if:options.with_left_approval,1', 'array'],
            'approvals.left_approval.name' => ['required_if:options.with_left_approval,1', 'string'],
            'approvals.left_approval.position' => ['required_if:options.with_left_approval,1', 'string'],
            'approvals.left_approval.label' => ['required_if:options.with_left_approval,1', 'string'],

            'approvals.right_approval' => ['required_if:options.with_right_approval,1', 'array'],
            'approvals.right_approval.name' => ['required_if:options.with_right_approval,1', 'string'],
            'approvals.right_approval.position' => ['required_if:options.with_right_approval,1', 'string'],
            'approvals.right_approval.label' => ['required_if:options.with_right_approval,1', 'string'],

            'left_signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg'],
            'right_signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg'],
        ];
    }
}
