<?php

namespace App\Http\Requests\MyBarangay;

use App\Rules\ValidPhoneNumber;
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
            'address' => ['nullable', 'string', 'max:255'],
            'contact_no' => ['nullable', 'string'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'barangay_logo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'city_logo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'start_term' => ['nullable', 'digits:4', 'integer'],
            'end_term' => ['nullable', 'digits:4', 'integer', 'gte:start_term']
        ];
    }
}
