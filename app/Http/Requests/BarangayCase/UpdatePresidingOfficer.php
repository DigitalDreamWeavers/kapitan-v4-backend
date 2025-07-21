<?php

namespace App\Http\Requests\BarangayCase;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePresidingOfficer extends FormRequest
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
            // Presiding officers
            'punong_barangay_name' => ['required', 'string'],
            'barangay_secretary_name' => ['required', 'string'],
            'lupon_chairman_name' => ['required', 'string'],
            'lupon_secretary_name' => ['required', 'string'],
            'pangkat_member_name' => ['required', 'string'],
            'warrant_officer_name' => ['required', 'string'],
        ];
    }
}
