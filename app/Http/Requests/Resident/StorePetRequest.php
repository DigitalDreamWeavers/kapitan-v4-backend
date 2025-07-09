<?php

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;

class StorePetRequest extends FormRequest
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
            'full_name' => 'required|string|max:100',
            'photo' => 'nullable',
            'date_of_birth' => 'nullable',
            'gender' => 'sometimes|required|in:Male,Female',
            'type' => 'required|string|max:20',
            'resident_id' => 'required|exists:residents,id',

        ];
    }
}
