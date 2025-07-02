<?php

namespace App\Rules;

use App\Models\BarangayPurok;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PurokExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingPurok = BarangayPurok::where('id', $value)
            ->where('barangay_profile_id', tenant('id'))
            ->exists();

        if (!$existingPurok) {
            $fail('The selected purok does not exist in barangay.');
        }
    }
}
