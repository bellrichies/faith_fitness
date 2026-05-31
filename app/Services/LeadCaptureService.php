<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\LeadCaptureRepository;

final class LeadCaptureService
{
    public function __construct(
        private readonly LeadCaptureRepository $repo,
    ) {
    }

    /**
     * Store a lead capture entry.
     * Duplicate submissions are silently accepted to avoid enumeration.
     */
    public function store(string $email, string $whatsappNumber): void
    {
        $this->repo->create([
            'email'            => strtolower(trim($email)),
            'whatsapp_number'  => trim($whatsappNumber),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);
    }
}
