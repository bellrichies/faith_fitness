<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Services\RegistrationService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Database;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;
use FaithFitness\Validation\RegistrationRequestValidator;

final class RegistrationController
{
    public function __construct(
        private readonly View                        $view,
        private readonly Config                      $config,
        private readonly Database                    $db,
        private readonly RegistrationService         $registrationService,
        private readonly RegistrationRepository      $registrationRepo,
        private readonly TicketPackageRepository     $ticketRepo,
        private readonly EventSettingsRepository     $settingsRepo,
        private readonly RegistrationRequestValidator $validator,
        private readonly Session                     $session,
    ) {
    }

    /** GET /register */
    public function create(Request $request): Response
    {
        $settings = $this->settingsRepo->first() ?? [];

        if (($settings['sales_status'] ?? 'open') === 'closed' || ($settings['sales_status'] ?? 'open') === 'sold_out') {
            return Response::html($this->view->render('pages/registration/closed', [
                'pageTitle'             => 'Registration Closed | Faith & Fitness Rally Lagos',
                'contactPhone'          => $this->config->get('app.contact.phone'),
                'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
            ], 'layouts/public'));
        }

        $packages        = $this->ticketRepo->allActive();
        $selectedPackage = $request->input('package', '');

        return Response::html($this->view->render('pages/registration/create', [
            'pageTitle'             => 'Register | Faith & Fitness Rally Lagos',
            'metaDescription'       => 'Register for Faith & Fitness Rally Lagos. Choose your ticket package and secure your spot.',
            'canonicalUrl'          => url('/register'),
            'packages'              => $packages,
            'selectedPackage'       => $selectedPackage,
            'old'                   => $this->session->get('_old_input', []),
            'errors'                => $this->session->get('_errors', []),
            'privacyVersion'        => $this->config->get('app.privacy.version', '1.0'),
            'contactPhone'          => $this->config->get('app.contact.phone'),
            'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
        ], 'layouts/public'));
    }

    /** POST /register */
    public function store(Request $request): Response
    {
        $data   = $request->all();
        $errors = $this->validator->validate($data);

        // Always run server-side duplicate check
        $dupeResult = $this->registrationService->checkDuplicate(
            $data['email'] ?? '',
            $data['phone'] ?? ''
        );

        $hasDuplicate = $dupeResult['email'] || $dupeResult['phone'];
        $confirmed    = filter_var($data['duplicate_confirmed'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($hasDuplicate && ! $confirmed) {
            $dupeMsg = [];
            if ($dupeResult['email']) {
                $dupeMsg[] = "email ({$data['email']})";
            }
            if ($dupeResult['phone']) {
                $dupeMsg[] = "phone number ({$data['phone']})";
            }

            if ($request->wantsJson()) {
                return Response::json([
                    'success'   => false,
                    'duplicate' => true,
                    'message'   => 'A registration already exists with this ' . implode(' and ', $dupeMsg) . '.',
                    'existing'  => [
                        'code' => $dupeResult['email']['registration_code'] ?? $dupeResult['phone']['registration_code'] ?? null,
                    ],
                ], 409);
            }

            $this->session->set('_old_input', $data);
            $this->session->set('_duplicate_warning', [
                'message' => 'A registration already exists with this ' . implode(' and ', $dupeMsg) . '. Click confirm below to continue.',
                'code'    => $dupeResult['email']['registration_code'] ?? $dupeResult['phone']['registration_code'] ?? null,
            ]);

            return Response::redirect('/register');
        }

        if (! empty($errors)) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
            }

            $this->session->set('_old_input', $data);
            $this->session->set('_errors', $errors);

            return Response::redirect('/register');
        }

        // Verify package is active
        $package = $this->ticketRepo->find((int) ($data['ticket_package_id'] ?? 0));

        if (! $package || ! $package['is_active']) {
            $errors['ticket_package_id'] = ['The selected ticket package is not available.'];

            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
            }

            $this->session->set('_old_input', $data);
            $this->session->set('_errors', $errors);

            return Response::redirect('/register');
        }

        try {
            $result = $this->registrationService->create($data);
            $code   = $result['registration']['registration_code'];

            $this->session->forget('_old_input');
            $this->session->forget('_errors');
            $this->session->forget('_duplicate_warning');

            if ($request->wantsJson()) {
                return Response::json([
                    'success'   => true,
                    'message'   => 'Registration created successfully.',
                    'data'      => ['registration_code' => $code, 'redirect' => url('/payment/' . $code)],
                ]);
            }

            return Response::redirect('/payment/' . $code);
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Registration failed. Please try again.'], 500);
            }

            $this->session->set('_old_input', $data);
            $this->session->set('_errors', ['general' => [$e->getMessage()]]);

            return Response::redirect('/register');
        }
    }

    /** POST /register/check-duplicate */
    public function checkDuplicate(Request $request): Response
    {
        $email  = strtolower(trim($request->input('email', '')));
        $phone  = trim($request->input('phone', ''));
        $result = $this->registrationService->checkDuplicate($email, $phone);

        $hasDupe = $result['email'] || $result['phone'];

        return Response::json([
            'duplicate' => $hasDupe,
            'email'     => $result['email'] !== null,
            'phone'     => $result['phone'] !== null,
            'code'      => $hasDupe ? ($result['email']['registration_code'] ?? $result['phone']['registration_code'] ?? null) : null,
        ]);
    }

    /** GET /registration/success/{registrationCode} */
    public function success(Request $request, string $registrationCode): Response
    {
        $registration = $this->registrationRepo->findByCode($registrationCode);

        if (! $registration) {
            return Response::redirect('/');
        }

        $settings = $this->settingsRepo->first() ?? [];

        // Only show WhatsApp community link for paid/checked_in attendees
        $showWhatsAppCommunity = in_array($registration['status'], ['paid', 'checked_in'], true)
            && ! empty($settings['whatsapp_group_url']);

        return Response::html($this->view->render('pages/registration/success', [
            'pageTitle'             => 'Registration Confirmed | Faith & Fitness Rally Lagos',
            'registration'          => $registration,
            'showWhatsAppCommunity' => $showWhatsAppCommunity,
            'whatsappGroupUrl'      => $showWhatsAppCommunity ? $settings['whatsapp_group_url'] : null,
            'eventDate'             => ! empty($settings['event_date']) ? date('l, F j, Y', strtotime($settings['event_date'])) : null,
            'eventTime'             => ! empty($settings['event_time']) ? date('g:i A', strtotime($settings['event_time'])) : null,
            'eventVenue'            => $settings['venue'] ?? null,
            'contactPhone'          => $this->config->get('app.contact.phone'),
            'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
        ], 'layouts/public'));
    }
}
