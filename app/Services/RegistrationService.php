<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;

final class RegistrationService
{
    public function __construct(
        private readonly Database                $db,
        private readonly RegistrationRepository  $registrationRepo,
        private readonly TicketPackageRepository $ticketRepo,
        private readonly PaymentRepository       $paymentRepo,
        private readonly Logger                  $logger,
    ) {
    }

    /**
     * Check for duplicate email or phone registrations.
     *
     * @return array{email: array<string,mixed>|null, phone: array<string,mixed>|null}
     */
    public function checkDuplicate(string $email, string $phone): array
    {
        return [
            'email' => $this->registrationRepo->findByEmail($email),
            'phone' => $this->registrationRepo->findByPhone($phone),
        ];
    }

    /**
     * Create a registration and its initial payment record inside a single transaction.
     *
     * @param array<string, mixed> $data Validated registration data
     * @return array{registration: array<string, mixed>}
     * @throws \RuntimeException on validation or database failure
     */
    public function create(array $data): array
    {
        $package = $this->ticketRepo->find((int) $data['ticket_package_id']);

        if (! $package || ! $package['is_active']) {
            throw new \RuntimeException('Selected ticket package is not available.');
        }

        $code = $this->generateRegistrationCode();

        return $this->db->transaction(function () use ($data, $package, $code): array {
            $now = date('Y-m-d H:i:s');

            $registrationId = $this->registrationRepo->create([
                'ticket_package_id'   => (int) $package['id'],
                'registration_code'   => $code,
                'full_name'           => trim($data['full_name']),
                'phone'               => trim($data['phone']),
                'email'               => strtolower(trim($data['email'])),
                'gender'              => $data['gender'] ?? null,
                'age_range'           => $data['age_range'] ?? null,
                'emergency_contact'   => $data['emergency_contact'] ?? null,
                'fitness_level'       => $data['fitness_level'] ?? null,
                'medical_note'        => $data['medical_note'] ?? null,
                'waiver_accepted_at'  => ! empty($data['waiver_accepted']) ? $now : null,
                'consent_accepted_at' => ! empty($data['communication_consent']) ? $now : null,
                'privacy_consent_at'  => ! empty($data['privacy_consent']) ? $now : null,
                'status'              => 'pending_payment',
                'amount'              => $package['price'],
                'currency'            => $package['currency'] ?? 'NGN',
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);

            $registration = $this->registrationRepo->find($registrationId);

            if (! $registration) {
                throw new \RuntimeException('Failed to retrieve created registration.');
            }

            $this->logger->info('Registration created.', [
                'registration_id'   => $registrationId,
                'registration_code' => $code,
                'package'           => $package['name'],
            ]);

            return ['registration' => $registration];
        });
    }

    /**
     * Generate a unique FFRL-YYYY-RANDOM registration code.
     */
    public function generateRegistrationCode(): string
    {
        $year = date('Y');

        do {
            $random = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
            $code   = "FFRL-{$year}-{$random}";
        } while ($this->registrationRepo->codeExists($code));

        return $code;
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->registrationRepo->updateStatus($id, $status);
    }

    public function markPaid(int $id): void
    {
        $this->registrationRepo->markPaid($id);
    }

    public function markCheckedIn(int $id): void
    {
        $this->registrationRepo->markCheckedIn($id);
    }
}
