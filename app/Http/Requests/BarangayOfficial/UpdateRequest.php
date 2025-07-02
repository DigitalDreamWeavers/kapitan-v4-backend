<?php

namespace App\Http\Requests\BarangayOfficial;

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
            'position' => ['required', 'exists:barangay_positions,id'],
            'name' => ['required', 'string', 'max:255'],
            'show_certificate' => ['required', 'in:0,1'],
            'show_certificate_photo' => ['required', 'in:0,1'],
            'show_certificate_position' => ['required', 'in:0,1'],
            'show_certificate_committees' => ['required', 'in:0,1'],
            'committees' => ['nullable', 'array'],
            'prefix' => 'required',
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'start_term' => ['required', 'digits:4', 'integer'],
            'end_term' => ['required', 'digits:4', 'integer', 'gte:start_term'],
            'signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }
}
