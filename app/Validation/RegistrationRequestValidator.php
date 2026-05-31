<?php

declare(strict_types=1);

namespace FaithFitness\Validation;

final class RegistrationRequestValidator extends BaseValidator
{
    public function validate(array $data): array
    {
        $this->errors = [];

        $this->required($data, 'full_name', 'Full name');
        $this->maxLength($data, 'full_name', 190, 'Full name');

        $this->required($data, 'phone', 'Phone number');
        $this->minLength($data, 'phone', 7, 'Phone number');
        $this->maxLength($data, 'phone', 50, 'Phone number');

        $this->required($data, 'email', 'Email address');
        $this->email($data, 'email', 'Email address');

        $this->required($data, 'ticket_package_id', 'Ticket package');

        if (! empty($data['ticket_package_id']) && ! is_numeric($data['ticket_package_id'])) {
            $this->addError('ticket_package_id', 'Invalid ticket package selected.');
        }

        $this->accepted($data, 'waiver_accepted', 'Participation waiver');
        $this->accepted($data, 'privacy_consent', 'Privacy policy consent');

        if (! empty($data['medical_note']) && mb_strlen($data['medical_note']) > 5000) {
            $this->addError('medical_note', 'Medical note must not exceed 5000 characters.');
        }

        return $this->errors;
    }
}
