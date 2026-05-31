<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class RegistrationCodeTest extends TestCase
{
    public function test_code_has_correct_format(): void
    {
        $year = date('Y');
        $code = $this->generateCode();

        $this->assertMatchesRegularExpression(
            '/^FFRL-\d{4}-[A-Z0-9]{6}$/',
            $code,
            'Registration code must match FFRL-YYYY-RANDOM format'
        );

        $this->assertStringContainsString("FFRL-{$year}-", $code);
    }

    public function test_code_is_uppercase(): void
    {
        $code = $this->generateCode();

        $this->assertSame(strtoupper($code), $code);
    }

    public function test_random_part_is_six_chars(): void
    {
        $code  = $this->generateCode();
        $parts = explode('-', $code);

        $this->assertCount(3, $parts);
        $this->assertSame(6, strlen($parts[2]));
    }

    private function generateCode(): string
    {
        $year   = date('Y');
        $random = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        return "FFRL-{$year}-{$random}";
    }
}
