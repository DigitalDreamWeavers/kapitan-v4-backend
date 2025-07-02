<?php

namespace App\Rules\Permission;

use Closure;
use App\Models\Permission;
use Illuminate\Contracts\Validation\ValidationRule;

class PermissionExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingPermission = Permission::where('name', $value)
            ->where('barangay_profile_id', tenant('id'))
            ->first();

        if (!$existingPermission) {
            $fail('The selected permission does not exist.');
        }
    }
}
