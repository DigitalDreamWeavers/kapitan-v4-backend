<?php

namespace App\Rules\User;

use Closure;
use App\Models\Role;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingRole = Role::where('name', $value)->where('barangay_profile_id', tenant('id'))->first();

        if (!$existingRole) {
            $fail('The selected role does not exist.');
        }
    }
}
