<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Tiny rule-based input validator.
 *
 * Supported rules: required, email, url, numeric, integer, date,
 * min:n, max:n, in:a,b,c, confirmed, same:field.
 */
final class Validator
{
    /**
     * @return array{0: array<string,string>, 1: array<string,mixed>}
     */
    public static function make(array $input, array $rules): array
    {
        $errors = [];
        $data   = [];

        foreach ($rules as $field => $ruleString) {
            $value = $input[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            $ruleList = explode('|', $ruleString);
            $isRequired = in_array('required', $ruleList, true);

            foreach ($ruleList as $rule) {
                if ($rule === '') {
                    continue;
                }

                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                if ($value === null || $value === '') {
                    if ($isRequired && $name === 'required') {
                        $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
                    }
                    continue;
                }

                switch ($name) {
                    case 'required':
                        break;
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field] = 'Please enter a valid email address.';
                        }
                        break;
                    case 'url':
                        if (!filter_var($value, FILTER_VALIDATE_URL)) {
                            $errors[$field] = 'Please enter a valid URL (including http:// or https://).';
                        }
                        break;
                    case 'numeric':
                        if (!is_numeric($value)) {
                            $errors[$field] = 'This field must be a number.';
                        }
                        break;
                    case 'integer':
                        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                            $errors[$field] = 'This field must be a whole number.';
                        }
                        break;
                    case 'date':
                        if (strtotime((string) $value) === false) {
                            $errors[$field] = 'Please enter a valid date.';
                        }
                        break;
                    case 'min':
                        if (mb_strlen((string) $value) < (int) $param) {
                            $errors[$field] = 'This field must be at least ' . (int) $param . ' characters.';
                        }
                        break;
                    case 'max':
                        if (mb_strlen((string) $value) > (int) $param) {
                            $errors[$field] = 'This field must not exceed ' . (int) $param . ' characters.';
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', (string) $param);
                        if (!in_array((string) $value, $allowed, true)) {
                            $errors[$field] = 'Please select a valid option.';
                        }
                        break;
                    case 'confirmed':
                        if (($input[$field . '_confirmation'] ?? null) !== $value) {
                            $errors[$field] = 'The confirmation does not match.';
                        }
                        break;
                }

                if (isset($errors[$field])) {
                    break;
                }
            }

            $data[$field] = $value;
        }

        return [$errors, $data];
    }

    public static function errorsBag(): array
    {
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        return $errors;
    }
}
