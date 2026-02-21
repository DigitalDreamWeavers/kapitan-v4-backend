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
        $firstName = $this->request->first_name;
        $middleName = $this->request->middle_name;
        $lastName = $this->request->last_name;
        $dob = $this->request->date_of_birth;

        $existingResident = Resident::where('first_name', $firstName)
            ->where('last_name', $lastName)
            ->whereDate('date_of_birth', $dob)
            ->where('barangay_id', tenant('barangay_id'))
            ->where(function ($query) use ($middleName) {
                if (empty($middleName)) {
                    $query->whereNull('middle_name')->orWhere('middle_name', '');
                } else {
                    $query->where('middle_name', $middleName);
                }
            })
            ->when($this->exceptId, function ($query) {
                $query->where('id', '!=', $this->exceptId);
            })
            ->first();

        if ($existingResident) {
            $fail("Resident already exists.");
        }
    }
}
