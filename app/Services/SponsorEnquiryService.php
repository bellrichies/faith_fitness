<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\SponsorEnquiryRepository;

final class SponsorEnquiryService
{
    private const VALID_INTEREST_TYPES = ['financial_sponsor', 'product_sponsor', 'fitness_partner', 'media_partner'];

    public function __construct(
        private readonly SponsorEnquiryRepository $repo,
        private readonly EmailQueueService         $emailQueue,
    ) {
    }

    public function create(array $data): int
    {
        if (! in_array($data['interest_type'] ?? '', self::VALID_INTEREST_TYPES, true)) {
            throw new \InvalidArgumentException('Invalid sponsorship interest type.');
        }

        $id = $this->repo->create([
            'organization_name' => trim($data['organization_name']),
            'contact_name'      => trim($data['contact_name']),
            'email'             => strtolower(trim($data['email'])),
            'phone'             => trim($data['phone'] ?? ''),
            'message'           => trim($data['message'] ?? ''),
            'interest_type'     => $data['interest_type'],
            'status'            => 'new',
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        $this->emailQueue->dispatch('sponsor_enquiry_notification', [
            'enquiry_id'        => $id,
            'organization_name' => trim($data['organization_name']),
            'contact_name'      => trim($data['contact_name']),
            'email'             => strtolower(trim($data['email'])),
            'interest_type'     => $data['interest_type'],
        ]);

        return $id;
    }
}
