<?php
namespace App\Validations;

class LoginValidation extends \ALF\Validation {
    protected function rules() {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }
}
