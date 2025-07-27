<?php

namespace App\Http\Requests\BarangayPersonnel;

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

    public function __construct(ValidationFactory $validationFactory)
    {
        $validationFactory->extend('unique_name', function ($attribute, $value, $parameters, $validator) {
            $data = $validator->getData();

            $barangay = tenant();

            $checking = $barangay->personnels()->where('name', $data['name'])->when(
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
            'name' => ['required', 'string', 'max:255', 'unique_name'],
            'position' => ['required', 'exists:barangay_positions,id'],
            'contact_no' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'position.required' => 'The position field is required.',
            'contact_no.max' => 'The contact number may not be greater than 20 characters.',
            'email.email' => 'The email must be a valid email address.',
            'address.required' => 'The address field is required.',
            'photo.image' => 'The photo must be an image.',
        ];
    }
}
