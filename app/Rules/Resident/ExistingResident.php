<?php

namespace App\Rules\Resident;

use Closure;
use App\Models\Resident;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class ExistingResident implements ValidationRule
{
    public function __construct(
        private Request $request,
        private ?int $exceptId = null // ID to exclude (e.g. for updates)
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingResident = Resident::where('first_name', $this->request->first_name)
            ->where('middle_name', $this->request->middle_name)
            ->where('last_name', $this->request->last_name)
            ->whereDate('date_of_birth', $this->request->date_of_birth)
            ->where('barangay_id', tenant('barangay_id'))
            ->when($this->exceptId, function ($query) {
                $query->where('id', '!=', $this->exceptId);
            })
            ->first();

        if ($existingResident) {
            $fail("Resident already exists.");
        }
    }
}
