<?php

namespace App\Rules\BarangayBusinessType;

use Closure;
use App\Models\BarangayBusinessType;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueName implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    private $exceptId;

    public function __construct($exceptId = null)
    {
        $this->exceptId = $exceptId;
    }
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingBusinessType = BarangayBusinessType::where('name', $value)
            ->when($this->exceptId, function ($query) {
                $query->where('id', '!=', $this->exceptId);
            })->first();

        if ($existingBusinessType) {
            $fail('The ' . $attribute . ' has already been taken.');
        }
    }
}
