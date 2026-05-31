<?php

declare(strict_types=1);

namespace FaithFitness\Validation;

final class SponsorEnquiryRequestValidator extends BaseValidator
{
    private const INTEREST_TYPES = ['financial_sponsor', 'product_sponsor', 'fitness_partner', 'media_partner'];

    public function validate(array $data): array
    {
        $this->errors = [];

        $this->required($data, 'organization_name', 'Organization name');
        $this->maxLength($data, 'organization_name', 190, 'Organization name');

        $this->required($data, 'contact_name', 'Contact name');
        $this->maxLength($data, 'contact_name', 190, 'Contact name');

        $this->required($data, 'email', 'Email address');
        $this->email($data, 'email', 'Email address');

        $this->required($data, 'interest_type', 'Sponsorship interest');
        $this->inList($data, 'interest_type', self::INTEREST_TYPES, 'Sponsorship interest');

        return $this->errors;
    }
}
