<?php

namespace App\Rules\Role;

use Closure;
use App\Models\Role;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueRole implements ValidationRule
{
    protected $exceptId;

    public function __construct($exceptId = null)
    {
        $this->exceptId = $exceptId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = Role::where('name', $value)
            ->where('barangay_profile_id', tenant('id'));

        if ($this->exceptId) {
            $query->where('id', '!=', $this->exceptId);
        }

        if ($query->exists()) {
            $fail('Role already exists.');
        }
    }
}
