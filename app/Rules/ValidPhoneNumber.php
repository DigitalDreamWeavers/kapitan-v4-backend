<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        // Strip non-numeric characters
        $cleanValue = preg_replace('/[^0-9]/', '', $value);

        if (strlen($cleanValue) !== 11 || $cleanValue[0] !== '0' || $cleanValue[1] !== '9') {
            $fail('The ' . $attribute . ' must be a valid 11-digit mobile number starting with 09.');
        }
    }
}