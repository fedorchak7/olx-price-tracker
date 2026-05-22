<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidOlxAdUrl implements ValidationRule
{
    public const PATTERN = '#^https?://(www\.)?olx\.ua/d/(uk/)?ob[yj]avlenie/.+-ID[\w]+\.html#i';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false) {
            $fail('The :attribute must be a valid URL.');

            return;
        }

        if (! preg_match(self::PATTERN, $value)) {
            $fail('The :attribute must be a valid OLX.ua listing URL.');
        }
    }
}
