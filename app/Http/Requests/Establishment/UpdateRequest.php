<?php

namespace App\Http\Requests\Establishment;

use App\Rules\PurokExists;
use App\Rules\StreetExists;
use App\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Establishment\BusinessTypeExists;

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
            'name' => ['required', 'string', 'max:255'],
            'purok' => ['nullable', 'integer', new PurokExists],
            'street' => ['nullable', 'integer', new StreetExists],
            'type' => ['required', 'string'],
            'contact_no' => ['required', 'string', 'max:15', new ValidPhoneNumber],
            'latitude' => ['nullable'],
            'longitude' => ['nullable'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_contact_no' => ['required', 'string', 'max:15', new ValidPhoneNumber],
            'owner_email' => ['nullable', 'string', 'email', 'max:255'],
            'owner_address' => ['nullable', 'string', 'max:255'],
            'owner_photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
        ];
    }
}
