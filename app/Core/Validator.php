<?php

namespace App\Core;

class Validator
{
    private $errors = [];

    public function validate($data, $rules)
    {
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            $rulesArray = explode('|', $fieldRules);

            foreach ($rulesArray as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $this->errors[$field][] = "O campo $field é obrigatório.";
                }
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "O campo $field deve ser um e-mail válido.";
                }
                // Adicione mais regras conforme necessário
            }
        }

        return empty($this->errors);
    }

    public function getErrors()
    {
        return $this->errors;
    }
}
