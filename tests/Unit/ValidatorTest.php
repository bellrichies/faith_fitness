<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use FaithFitness\Validation\RegistrationRequestValidator;
use FaithFitness\Validation\LeadCaptureRequestValidator;
use FaithFitness\Validation\SponsorEnquiryRequestValidator;
use FaithFitness\Validation\AdminLoginRequestValidator;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    private function validRegistrationData(): array
    {
        return [
            'full_name'          => 'John Doe',
            'phone'              => '+2348012345678',
            'email'              => 'john@example.com',
            'ticket_package_id'  => '1',
            'waiver_accepted'    => '1',
            'privacy_consent'    => '1',
        ];
    }

    public function test_valid_registration_passes(): void
    {
        $validator = new RegistrationRequestValidator();
        $errors    = $validator->validate($this->validRegistrationData());

        $this->assertEmpty($errors);
    }

    public function test_missing_full_name_fails(): void
    {
        $validator = new RegistrationRequestValidator();
        $data      = $this->validRegistrationData();
        unset($data['full_name']);

        $errors = $validator->validate($data);

        $this->assertArrayHasKey('full_name', $errors);
    }

    public function test_invalid_email_fails(): void
    {
        $validator = new RegistrationRequestValidator();
        $data      = array_merge($this->validRegistrationData(), ['email' => 'not-an-email']);

        $errors = $validator->validate($data);

        $this->assertArrayHasKey('email', $errors);
    }

    public function test_missing_waiver_fails(): void
    {
        $validator = new RegistrationRequestValidator();
        $data      = $this->validRegistrationData();
        unset($data['waiver_accepted']);

        $errors = $validator->validate($data);

        $this->assertArrayHasKey('waiver_accepted', $errors);
    }

    public function test_missing_privacy_consent_fails(): void
    {
        $validator = new RegistrationRequestValidator();
        $data      = $this->validRegistrationData();
        unset($data['privacy_consent']);

        $errors = $validator->validate($data);

        $this->assertArrayHasKey('privacy_consent', $errors);
    }

    public function test_missing_ticket_package_fails(): void
    {
        $validator = new RegistrationRequestValidator();
        $data      = $this->validRegistrationData();
        unset($data['ticket_package_id']);

        $errors = $validator->validate($data);

        $this->assertArrayHasKey('ticket_package_id', $errors);
    }

    public function test_lead_capture_valid(): void
    {
        $validator = new LeadCaptureRequestValidator();
        $errors    = $validator->validate(['email' => 'user@example.com', 'whatsapp_number' => '+2348012345678']);

        $this->assertEmpty($errors);
    }

    public function test_lead_capture_invalid_email_fails(): void
    {
        $validator = new LeadCaptureRequestValidator();
        $errors    = $validator->validate(['email' => 'bad-email', 'whatsapp_number' => '+234801234567']);

        $this->assertArrayHasKey('email', $errors);
    }

    public function test_lead_capture_missing_whatsapp_fails(): void
    {
        $validator = new LeadCaptureRequestValidator();
        $errors    = $validator->validate(['email' => 'user@example.com', 'whatsapp_number' => '']);

        $this->assertArrayHasKey('whatsapp_number', $errors);
    }

    public function test_sponsor_enquiry_valid(): void
    {
        $validator = new SponsorEnquiryRequestValidator();
        $errors    = $validator->validate([
            'organization_name' => 'Acme Corp',
            'contact_name'      => 'Jane Doe',
            'email'             => 'jane@acme.com',
            'interest_type'     => 'financial_sponsor',
        ]);

        $this->assertEmpty($errors);
    }

    public function test_sponsor_enquiry_invalid_interest_type_fails(): void
    {
        $validator = new SponsorEnquiryRequestValidator();
        $errors    = $validator->validate([
            'organization_name' => 'Acme',
            'contact_name'      => 'Jane',
            'email'             => 'jane@acme.com',
            'interest_type'     => 'invalid_type',
        ]);

        $this->assertArrayHasKey('interest_type', $errors);
    }

    public function test_admin_login_valid(): void
    {
        $validator = new AdminLoginRequestValidator();
        $errors    = $validator->validate(['email' => 'admin@example.com', 'password' => 'secret123']);

        $this->assertEmpty($errors);
    }

    public function test_admin_login_short_password_fails(): void
    {
        $validator = new AdminLoginRequestValidator();
        $errors    = $validator->validate(['email' => 'admin@example.com', 'password' => 'abc']);

        $this->assertArrayHasKey('password', $errors);
    }
}
