<?php

namespace App\Rules;

use Closure;
use App\Models\BarangayStreet;
use Illuminate\Contracts\Validation\ValidationRule;

class StreetExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingStreet = BarangayStreet::where('id', $value)
            ->where('barangay_profile_id', tenant('id'))
            ->exists();

        if (!$existingStreet) {
            $fail('The selected street does not exist in barangay.');
        }
    }
}
