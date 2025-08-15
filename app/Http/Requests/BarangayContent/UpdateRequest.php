<?php

namespace App\Http\Requests\BarangayContent;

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

    public function prepareForValidation(): void
    {
        $facilities = $this->input('facilities', []);

        foreach ($facilities as $i => $facility) {
            if (isset($facility['photos'])) {
                $facilities[$i]['photos'] = parseData($facility['photos']);
            }
        }

        $this->merge([
            'quick_facts' => parseData($this->input('quick_facts')),
            'notice_boards' => parseData($this->input('notice_boards')),
            'trivias' => parseData($this->input('trivias')),
            'tourists_spots' => parseData($this->input('tourists_spots')),
            'news' => parseData($this->input('news')),
            'socials' => parseData($this->input('socials')),
            'adjacent_locations' => parseData($this->input('adjacent_locations')),
            'facilities' => $facilities,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contents' => ['nullable', 'string'],
            'chairman_message' => ['nullable', 'string'],
            'history_heritage' => ['nullable', 'string'],
            'introduction' => ['nullable', 'string'],

            // quick facts
            'quick_facts' => ['nullable', 'array'],
            'quick_facts.*.name' => ['required_with:quick_facts', 'string'],
            'quick_facts.*.value' => ['required_with:quick_facts.*.name', 'string'],

            // notice boards
            'notice_boards' => ['nullable', 'array'],
            'notice_boards.*.title' => ['required_with:notice_boards', 'string'],
            'notice_boards.*.content' => ['required_with:notice_boards', 'string'],
            'notice_boards.*.date' => ['required_with:notice_boards', 'date'],
            'notice_boards.*.document' => ['nullable', 'mimes:pdf'], // Assuming document can be a file type
            'notice_boards.*.category' => ['nullable', 'string', 'in:1,2,3,4,5,6'],

            // if category 6
            'notice_boards.*.additional_details' => ['required_if:notice_boards.*.category,6', 'array'],
            'notice_boards.*.additional_details.*.stage' => ['required_with:notice_boards.*.additional_details.*.name', 'in:1,2,3,4'],
            'notice_boards.*.additional_details.*.document' => ['nullable', 'mimes:pdf'],

            // trivias
            'trivias' => ['nullable', 'array'],
            'trivias.*.content' => ['required_with:trivias', 'string'],

            // tourists spots
            'tourists_spots' => ['nullable', 'array'],
            'tourists_spots.*.name' => ['required_with:tourists_spots', 'string'],
            'tourists_spots.*.description' => ['required_with:tourists_spots', 'string'],
            'tourists_spots.*.location' => ['required_with:tourists_spots', 'string'],
            'tourists_spots.*.image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'], // Assuming image can be a file type

            // news 
            'news' => ['nullable', 'array'],
            'news.*.title' => ['required_with:news', 'string'],
            'news.*.content' => ['required_with:news', 'string'],
            'news.*.date' => ['required_with:news', 'date'],
            'news.*.source.from' => ['nullable', 'string'],
            'news.*.source.link' => ['nullable', 'string'],
            'news.*.photo' => ['nullable', 'mimes:jpeg,jpg,png', 'max:2048'], // Assuming document can be a file type

            'socials' => ['nullable', 'array'],
            'socials.*.name' => ['required_with:socials', 'string'],
            'socials.*.url' => ['required_with:socials.*.name'],

            'adjacent_locations' => ['nullable', 'array'],
            'adjacent_locations.*.name' => ['required_with:adjacent_locations', 'string'],
            'adjacent_locations.*.url' => ['required_with:adjacent_locations.*.name'],

            'location_and_physical_features' => ['nullable', 'string'],

            'facilities' => ['nullable', 'array'],
            'facilities.*.name' => ['required_with:facilities', 'string'],
            'facilities.*.photos' => ['nullable', 'array'],
            'facilities.*.photos.*' => ['image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ];
    }
}
