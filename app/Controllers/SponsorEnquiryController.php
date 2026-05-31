<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Services\SponsorEnquiryService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Validation\SponsorEnquiryRequestValidator;

final class SponsorEnquiryController
{
    public function __construct(
        private readonly SponsorEnquiryService          $service,
        private readonly SponsorEnquiryRequestValidator $validator,
    ) {
    }

    /** POST /sponsor-enquiry */
    public function store(Request $request): Response
    {
        $data   = $request->all();
        $errors = $this->validator->validate($data);

        if (! empty($errors)) {
            return Response::json(['success' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
        }

        try {
            $this->service->create($data);
        } catch (\Throwable $e) {
            return Response::json(['success' => false, 'message' => 'Unable to submit your enquiry. Please try again.'], 500);
        }

        return Response::json(['success' => true, 'message' => 'Thank you! We will be in touch shortly.']);
    }
}
