<?php

namespace App\Http\Requests\Building;

use App\Rules\PurokExists;
use App\Rules\StreetExists;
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
            'purok' => ['nullable', 'integer', new PurokExists],
            'street' => ['nullable', 'integer', new StreetExists],
            'house_number' => ['nullable', 'string', 'max:50'],
            'classification' => ['required', 'integer', 'in:1,2,3,4'], // 1: Lot Only, 2: Building Only, 3: Lot And Building, 4: Other,
            'landmark_north' => ['nullable', 'string', 'max:255'],
            'landmark_south' => ['nullable', 'string', 'max:255'],
            'landmark_east' => ['nullable', 'string', 'max:255'],
            'landmark_west' => ['nullable', 'string', 'max:255'],
            'size' => [
                'required',
                'string',
                'max:50',
                'regex:/^\d+(\.\d+)?\s?(sqm|SQM|Sqm)$/'
            ],
            'latitude' => ['nullable'],
            'longitude' => ['nullable'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_contact_no' => ['nullable', 'string', 'max:15', new ValidPhoneNumber],
            'owner_email' => ['nullable', 'string', 'email', 'max:255'],
            'owner_address' => ['nullable', 'string', 'max:255'],
            'owner_photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
        ];
    }
}
