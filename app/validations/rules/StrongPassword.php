<?php
namespace App\Validations\Rules;

class StrongPassword {

    public function validate(mixed $value, array $params, array $data, string $field) {
        if (!is_string($value)) {
            return false;
        }

        $valid = mb_strlen($value) >= 8
            && preg_match('/[A-Z]/', $value)
            && preg_match('/[a-z]/', $value)
            && preg_match('/[0-9]/', $value);

        return $valid ?: 'The ' . $field . ' field must be a strong password.';
    }
}
