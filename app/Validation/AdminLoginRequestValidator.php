<?php

declare(strict_types=1);

namespace FaithFitness\Validation;

final class AdminLoginRequestValidator extends BaseValidator
{
    public function validate(array $data): array
    {
        $this->errors = [];

        $this->required($data, 'email', 'Email address');
        $this->email($data, 'email', 'Email address');

        $this->required($data, 'password', 'Password');
        $this->minLength($data, 'password', 6, 'Password');

        return $this->errors;
    }
}
