<?php

namespace App\Http\Requests\BarangayCaseTemplate;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'case_level' => ['required', 'string', 'in:MEDIATION,CONCILIATION,CFA'],
            'name' => ['required', 'string', 'max:255', 'unique:barangay_case_templates,name,' . $this->route('id')],
            'description' => ['nullable', 'string'],

            // view
            'view' => ['required', 'array'],
            'view.index' => ['required', 'string'],
            'view.header' => ['required', 'string'],
            'view.content' => ['required', 'string'],
            'view.footer' => ['required', 'string'],

            // options 
            'options' => ['required', 'array'],
            'options.show_case_full_header' => ['required', 'boolean'],
            'options.show_punong_barangay' => ['required', 'boolead'],
            'options.show_barangay_secretary' => ['required', 'boolean'],
            'options.show_lupon_chairman' => ['required', 'boolean'],
            'options.show_lupon_secretary' => ['required', 'boolean'],
            'options.show_pangkat_chairman' => ['required', 'boolean'],
            'options.show_pangkat_secretary' => ['required', 'boolean'],
            'options.show_pangkat_member' => ['required', 'boolean'],
            'options.show_warrant_officer' => ['required', 'boolean'],

            // content 
            'content' => ['required', 'array'],
            'content.title' => ['required', 'string'],
            'content.subtitle' => ['nullable', 'string'],
            'content.body' => ['required', 'string'],

            // inputs
            'inputs' => ['required', 'array'],
            'inputs.*.type' => ['required', 'string'],
            'inputs.*.label' => ['required', 'string'],
            'inputs.*.key' => ['required', 'string'],
            'inputs.*.value' => ['nullable', 'string'],
        ];
    }
}
