<?php

namespace Core\Validation\Traits;

use DateTime;

trait Validates
{
    public function required(mixed $value): bool
    {
        if (is_null($value)) {
            return false;
        }

        if (is_string($value)) {
            return trim($value) !== '';
        }

        if (is_array($value)) {
            return count($value) > 0;
        }

        return true;
    }
    
    public function min(mixed $value, mixed $parameter): bool
    {
        return strlen((string) $value) >= (int) $parameter;
    }

    public function max(mixed $value, mixed $parameter): bool
    {
        return strlen((string) $value) <= (int) $parameter;
    }

    public function email(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function string(mixed $value): bool
    {
        return is_string($value);
    }

    public function integer(mixed $value): bool
    {
        return is_integer($value);
    }

    public function date(mixed $value): bool
    {
        $dateObject = DateTime::createFromFormat('Y-m-d', $value);

        return $dateObject
            && $dateObject->format('Y-m-d') === $value;
    }
}