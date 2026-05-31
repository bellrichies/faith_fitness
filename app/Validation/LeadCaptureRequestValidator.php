<?php

declare(strict_types=1);

namespace FaithFitness\Validation;

final class LeadCaptureRequestValidator extends BaseValidator
{
    public function validate(array $data): array
    {
        $this->errors = [];

        $this->required($data, 'email', 'Email address');
        $this->email($data, 'email', 'Email address');

        $this->required($data, 'whatsapp_number', 'WhatsApp number');
        $this->minLength($data, 'whatsapp_number', 7, 'WhatsApp number');
        $this->maxLength($data, 'whatsapp_number', 50, 'WhatsApp number');

        return $this->errors;
    }
}
