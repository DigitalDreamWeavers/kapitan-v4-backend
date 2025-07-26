<?php

namespace App\Http\Requests\BarangayCaseTemplate;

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

    public function prepareForValidation()
    {
        $this->merge([
            'options' => json_decode($this->input('options'), true),
            'view' => json_decode($this->input('view'), true),
            'content' => json_decode($this->input('content'), true),
            'inputs' => json_decode($this->input('inputs'), true),
            'tables' => json_decode($this->input('tables'), true),
        ]);
    }

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function ($attribute, $value, $parameters, $validator) {
            $data = $validator->getData();

            $barangay = tenant();

            $checking = $barangay->caseTemplates()->where('name', $data['name'])->when(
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
            'case_level' => ['required', 'string', 'in:MEDIATION,CONCILIATION,CFA'],
            'name' => ['required', 'string', 'max:255', 'unique_name'],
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
            'options.show_punong_barangay' => ['required', 'boolean'],
            'options.show_barangay_secretary' => ['required', 'boolean'],
            'options.show_lupon_chairman' => ['required', 'boolean'],
            'options.show_lupon_secretary' => ['required', 'boolean'],
            'options.show_pangkat_member' => ['required', 'boolean'],
            'options.show_warrant_officer' => ['required', 'boolean'],

            // content 
            'content' => ['required', 'array'],
            'content.title' => ['required', 'string'],
            'content.subtitle' => ['nullable', 'string'],
            'content.body' => ['required', 'string'],

            // tables
            'inputs' => ['nullable', 'array'],

            // tables
            'tables' => ['nullable', 'array'],
        ];
    }

    public function messages()
    {
        return [
            'name.unique_name' => 'The name has already been taken. Please choose a different name.',
        ];
    }
}
