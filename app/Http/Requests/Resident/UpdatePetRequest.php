<?php

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePetRequest extends FormRequest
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
            'full_name' => 'sometimes|required|string|max:100',
            'date_of_birth' => 'sometimes|required|date',
            'sex' => 'sometimes|required|in:Male,Female',
            'type' => 'sometimes|required|string|max:50',
            'photo' => 'nullable',
            'resident_id' => 'sometimes|required|exists:residents,id',

        ];
    }
}
