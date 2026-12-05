<?php

namespace App\Rules;

use App\Support\Pincode;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Six-digit Indian pincode with a valid postal circle, e.g. 400001.
 */
class ValidPincode implements ValidationRule
{
    public function __construct(private bool $required = false)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (blank($value)) {
            if ($this->required) {
                $fail('The pincode is required so nearby creators and startups can find you.');
            }

            return;
        }

        if (! Pincode::isValid((string) $value)) {
            $fail('Enter a real 6-digit Indian pincode, for example 400001.');
        }
    }
}
