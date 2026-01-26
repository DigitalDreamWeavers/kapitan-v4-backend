<?php

namespace App\Http\Requests\User;

use App\Rules\User\RoleExists;
use App\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mobile_no' => ['nullable', new ValidPhoneNumber],
            'password' => ['required', 'string', 'min:8'],
            'confirm_password' => ['required', 'string', 'min:8', 'same:password'],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'registrant_photo' => ['required', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'valid_id_photo' => ['required', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            'role' => ['required', 'string', new RoleExists],
        ];
    }
}
