<?php

namespace Core\Session;

class ManipulateInput
{
    private array $exceptionsInputs = [
        'password',
        'password_confirmation',
    ];

    public function __construct(
        protected array $data
    ) {}

    public function handle(): array
    {
        foreach ($this->data as $key => $value) {
            if (in_array($key, $this->exceptionsInputs, true)) {
                unset($this->data[$key]);
            }
        }

        return $this->data;
    }
}