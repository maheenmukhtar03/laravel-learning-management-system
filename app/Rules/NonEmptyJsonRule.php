<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NonEmptyJsonRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
       // Custom rule logic to check if the JSON is not empty
       $decodedValue = json_decode($value, true);
        if(empty($decodedValue))
        {
            $fail('The :attribute field must not be empty !.');
        }
    }
}
