<?php

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;

class AssistanceUpdateRequest extends FormRequest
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
            'description' => ['required', 'string', 'max:100'],
            'remarks' => ['nullable'],
            'date_received' => ['required', 'date', 'before_or_equal:now'],
            'photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
        ];
    }
}
