<?php

namespace Core\Validation;

use Core\Validation\Traits\Validates;

class Validator
{
    use Validates;

    private array $errors = [];
    private array $messages = [];

    public function __construct(
        private array $rules, 
        private array $data
    ) {
        $this->messages = require __DIR__ . '/Lang/messages.php';
    }

    public function passes(): bool
    {
        $this->errors = [];

        foreach($this->rules as $key => $values) {
            $this->validateAttribute($key, $values);
        }

        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !$this->passes();
    }

    private function validateAttribute(string $attribute, array $rules):  void
    {
        foreach ($rules as $rule) {
            [$rule, $parameter] = $this->parseRule($rule);

            if (!method_exists($this, $rule)) {
                throw new \InvalidArgumentException("A regra '{$rule}' não existe.");
            }

            if (!$this->{$rule}($this->data[$attribute] ?? null, $parameter)) {
                $this->errors[$attribute][] = $this->getErrorMessage(
                    $attribute,
                    $rule,
                    $parameter
                );
            }
        }
    }

    private function parseRule(string $rule): array
    {
        $values = explode(':', $rule);

        return [
            $values[0],
            $values[1] ?? null
        ];
    }

    private function getErrorMessage(
        string $attribute,
        string $rule,
        ?string $parameter = null
    ): string
    {
        return str_replace(
            [':attribute', ':parameter'],
            [$attribute, $parameter],
            $this->messages[$rule] ?? 'O campo :attribute é inválido.'
        );
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}