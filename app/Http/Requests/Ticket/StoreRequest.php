<?php

namespace App\Http\Requests\Ticket;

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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'priority' => 'nullable|string|in:low,medium,high',
            'status' => 'nullable|string|in:pending,open,closed',
        ];
    }

    public function messages(): array
    {
        return [
            // Title
            'title.required' => 'Please provide a title for the ticket.',
            'title.string' => 'The title must be a valid text string.',
            'title.max' => 'The title cannot exceed :max characters.',

            // Description
            'description.required' => 'A description is required to explain the issue.',
            'description.string' => 'The description must be valid text.',

            // Photo
            'photo.image' => 'The uploaded file must be an image.',
            'photo.mimes' => 'The photo must be in JPG, JPEG, or PNG format.',
            'photo.max' => 'The photo size cannot exceed 2MB.',

            // Priority
            'priority.in' => 'Priority must be either low, medium, or high.',

            // Status
            'status.in' => 'Status must be one of: pending, open, or closed.',

        ];
    }
}
