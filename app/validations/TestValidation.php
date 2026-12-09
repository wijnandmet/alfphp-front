<?php
namespace App\Validations;

class TestValidation extends \ALF\Validation {
    protected function rules() {
        return [
            'title' => 'required|string|max:20|min:2|unique:tests,title,{test}'
        ];
    }

    protected function authorise() {
        return true;
    }
}
