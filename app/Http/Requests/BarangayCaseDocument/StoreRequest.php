<?php

namespace App\Http\Requests\BarangayCaseDocument;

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
            'tables' => json_decode($this->input('tables'), true),
            'options' => json_decode($this->input('options'), true),
            'content' => json_decode($this->input('content'), true),
            'view' => json_decode($this->input('view'), true),
            'inputs' => json_decode($this->input('inputs'), true),
            'committees' => json_decode($this->input('committees'), true),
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
            'case_level' => ['required', 'string', 'in:MEDIATION,CONCILIATION,CFA'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'barangay_case_id' => ['required', 'exists:barangay_cases,id'],

            'view' => 'required|array',
            'view.index' => 'required',
            'view.header' => 'required',
            'view.content' => 'required',
            'view.footer' => 'required',

            'content' => 'required|array',
            'content.title' => 'required|string|max:255',
            'content.subtitle' => 'nullable|string|max:255',
            'content.body' => 'nullable|string',

            'options' => 'required|array',
            'options.show_case_full_header' => 'required|in:0,1',
            'options.show_punong_barangay' => 'required|in:0,1',
            'options.show_barangay_secretary' => 'required|in:0,1',
            'options.show_lupon_chairman' => 'required|in:0,1',
            'options.show_lupon_secretary' => 'required|in:0,1',
            'options.show_pangkat_member' => 'required|in:0,1',
            'options.show_warrant_officer' => 'required|in:0,1',

            'inputs' => 'nullable|array',
            'tables' => 'nullable|array',

            'committees' => 'required|array',
            'committees.punong_barangay_name' => 'required_if:options.show_punong_barangay,1',
            'committees.barangay_secretary_name' => 'required_if:options.show_barangay_secretary,1',
            'committees.lupon_chairman_name' => 'required_if:options.show_lupon_chairman,1',
            'committees.lupon_secretary_name' => 'required_if:options.show_lupon_secretary,1',
            'committees.pangkat_member_name' => 'required_if:options.show_pangkat_member,1',
            'committees.warrant_officer_name' => 'required_if:options.show_warrant_officer,1',
        ];
    }
}
