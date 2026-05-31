<?php

declare(strict_types=1);

namespace FaithFitness\Validation;

abstract class BaseValidator
{
    /** @var array<string, array<string>> */
    protected array $errors = [];

    /**
     * @return array<string, array<string>>
     */
    abstract public function validate(array $data): array;

    public function passes(array $data): bool
    {
        return empty($this->validate($data));
    }

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    protected function required(array $data, string $field, string $label): void
    {
        $value = $data[$field] ?? null;
        if ($value === null || $value === '') {
            $this->addError($field, "{$label} is required.");
        }
    }

    protected function email(array $data, string $field, string $label): void
    {
        if (! empty($data[$field]) && ! filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "{$label} must be a valid email address.");
        }
    }

    protected function minLength(array $data, string $field, int $min, string $label): void
    {
        if (! empty($data[$field]) && mb_strlen((string) $data[$field]) < $min) {
            $this->addError($field, "{$label} must be at least {$min} characters.");
        }
    }

    protected function maxLength(array $data, string $field, int $max, string $label): void
    {
        if (! empty($data[$field]) && mb_strlen((string) $data[$field]) > $max) {
            $this->addError($field, "{$label} must not exceed {$max} characters.");
        }
    }

    protected function inList(array $data, string $field, array $allowed, string $label): void
    {
        if (! empty($data[$field]) && ! in_array($data[$field], $allowed, true)) {
            $this->addError($field, "{$label} contains an invalid value.");
        }
    }

    protected function accepted(array $data, string $field, string $label): void
    {
        if (empty($data[$field]) || $data[$field] === '0' || $data[$field] === 'false') {
            $this->addError($field, "{$label} must be accepted.");
        }
    }
}
