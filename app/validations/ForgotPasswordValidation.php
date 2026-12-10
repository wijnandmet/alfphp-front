<?php
namespace App\Validations;

class ForgotPasswordValidation extends \ALF\Validation {
    protected function rules() {
        return [
            'email' => 'required|email',
        ];
    }
}
