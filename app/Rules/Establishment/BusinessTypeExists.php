<?php

namespace App\Rules\Establishment;

use App\Models\BarangayBusinessType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BusinessTypeExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingBusinessTypes = BarangayBusinessType::where('id', $value)
            ->where('barangay_profile_id', tenant('id'))
            ->exists();

        if (!$existingBusinessTypes) {
            $fail('The selected business type does not exists.');
        }
    }
}
