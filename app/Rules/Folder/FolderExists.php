<?php

namespace App\Rules\Folder;

use App\Models\Folder;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class FolderExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existsFolder = Folder::where('barangay_profile_id', tenant('id'))
            ->where('id', $value)
            ->exists();

        if (!$existsFolder) {
            $fail("The selected folder does not exist.");
        }
    }
}
