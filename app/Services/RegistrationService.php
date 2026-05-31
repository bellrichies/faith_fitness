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
    /** Registrations with a confirmed payment — block a new registration. */
    public const BLOCKING_STATUSES = ['paid', 'checked_in'];

    /** Registrations without a confirmed payment — safe to resume/reactivate. */
    public const RESUMABLE_STATUSES = ['pending_payment', 'payment_processing', 'failed', 'cancelled'];

    public function __construct(
        private readonly Database                $db,
        private readonly RegistrationRepository  $registrationRepo,
        private readonly TicketPackageRepository $ticketRepo,
        private readonly PaymentRepository       $paymentRepo,
        private readonly Logger                  $logger,
    ) {
    }

    /**
     * Inspect whether an email/phone already has a registration and classify it.
     *
     * @return array{
     *   exists: bool,
     *   outcome: 'none'|'resumable'|'blocked',
     *   registration: array<string,mixed>|null,
     *   matched: 'email'|'phone'|null
     * }
     */
    public function inspect(string $email, string $phone): array
    {
        $existing = $this->registrationRepo->findExisting($email, $phone);

        if (! $existing) {
            return ['exists' => false, 'outcome' => 'none', 'registration' => null, 'matched' => null];
        }

        $matched  = strtolower(trim($email)) === strtolower((string) $existing['email']) ? 'email' : 'phone';
        $blocked  = in_array($existing['status'], self::BLOCKING_STATUSES, true);

        return [
            'exists'       => true,
            'outcome'      => $blocked ? 'blocked' : 'resumable',
            'registration' => $existing,
            'matched'      => $matched,
        ];
    }

    /**
     * Back-compat shape used by the async duplicate-check endpoint.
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
     * Create a new registration, or resume an existing unpaid one for the same
     * applicant. Prevents duplicate registrations at the application layer and
     * relies on the unique email/phone DB constraints as a race-condition guard.
     *
     * @param array<string, mixed> $data Validated registration data
     * @return array{outcome: 'created'|'resumed'|'blocked', registration: array<string,mixed>}
     * @throws \RuntimeException when the package is unavailable
     */
    public function createOrResume(array $data): array
    {
        $package = $this->ticketRepo->find((int) ($data['ticket_package_id'] ?? 0));

        if (! $package || ! $package['is_active']) {
            throw new \RuntimeException('Selected ticket package is not available.');
        }

        $email = strtolower(trim($data['email']));
        $phone = trim($data['phone']);

        return $this->db->transaction(function () use ($data, $package, $email, $phone): array {
            $now = date('Y-m-d H:i:s');

            $fields = [
                'ticket_package_id'   => (int) $package['id'],
                'full_name'           => trim($data['full_name']),
                'phone'               => $phone,
                'email'               => $email,
                'gender'              => $data['gender'] ?? null,
                'age_range'           => $data['age_range'] ?? null,
                'emergency_contact'   => $data['emergency_contact'] ?? null,
                'fitness_level'       => $data['fitness_level'] ?? null,
                'medical_note'        => $data['medical_note'] ?? null,
                'waiver_accepted_at'  => ! empty($data['waiver_accepted']) ? $now : null,
                'consent_accepted_at' => ! empty($data['communication_consent']) ? $now : null,
                'privacy_consent_at'  => ! empty($data['privacy_consent']) ? $now : null,
                'amount'              => $package['price'],
                'currency'            => $package['currency'] ?? 'NGN',
            ];

            $existing = $this->registrationRepo->findExisting($email, $phone);

            if ($existing) {
                return $this->resolveExisting($existing, $fields, $package);
            }

            // No existing record — attempt a fresh insert. A concurrent request
            // could insert first; the unique email/phone index will reject the
            // race and we fall back to resolving the now-existing record.
            try {
                $code = $this->generateRegistrationCode();
                $id   = $this->registrationRepo->create(array_merge($fields, [
                    'registration_code' => $code,
                    'status'            => 'pending_payment',
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]));

                $registration = $this->registrationRepo->find($id);
                if (! $registration) {
                    throw new \RuntimeException('Failed to retrieve created registration.');
                }

                $this->logger->info('Registration created.', [
                    'registration_id'   => $id,
                    'registration_code' => $code,
                    'package'           => $package['name'],
                ]);

                return ['outcome' => 'created', 'registration' => $registration];
            } catch (\PDOException $e) {
                if (! $this->isUniqueViolation($e)) {
                    throw $e;
                }

                $this->logger->info('Concurrent registration detected; resolving to existing record.', ['email' => $email]);
                $existing = $this->registrationRepo->findExisting($email, $phone);

                if (! $existing) {
                    throw $e;
                }

                return $this->resolveExisting($existing, $fields, $package);
            }
        });
    }

    /**
     * Decide whether an existing registration blocks the applicant (already
     * paid) or can be resumed/reactivated with the latest details.
     *
     * @param array<string, mixed> $existing
     * @param array<string, mixed> $fields
     * @param array<string, mixed> $package
     * @return array{outcome: 'resumed'|'blocked', registration: array<string,mixed>}
     */
    private function resolveExisting(array $existing, array $fields, array $package): array
    {
        if (in_array($existing['status'], self::BLOCKING_STATUSES, true)) {
            $this->logger->info('Registration blocked: applicant already paid.', [
                'registration_id' => $existing['id'],
                'status'          => $existing['status'],
            ]);

            return ['outcome' => 'blocked', 'registration' => $existing];
        }

        // Resume: refresh details and return the record to pending_payment.
        $this->registrationRepo->reactivate((int) $existing['id'], $fields);
        $registration = $this->registrationRepo->find((int) $existing['id']);

        $this->logger->info('Registration resumed.', [
            'registration_id'   => $existing['id'],
            'registration_code' => $existing['registration_code'],
            'previous_status'   => $existing['status'],
        ]);

        return ['outcome' => 'resumed', 'registration' => $registration];
    }

    private function isUniqueViolation(\PDOException $e): bool
    {
        // MySQL: SQLSTATE 23000, driver error 1062.
        return $e->getCode() === '23000'
            || (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062);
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
