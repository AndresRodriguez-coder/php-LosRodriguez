<?php
namespace App\Rules;
use Illuminate\Contracts\Validation\Rule;

class ValidarCedulaColombia implements Rule {
    public function passes($attribute, $value) {
        return preg_match('/^[0-9]{7,10}$/', (string)$value) && $value > 100000;
    }
    public function message() {
        return 'El número de cédula no es válido para Colombia.';
    }
}
