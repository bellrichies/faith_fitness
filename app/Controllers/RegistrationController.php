<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Repositories\PaymentRepository;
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
        private readonly PaymentRepository           $paymentRepo,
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

        if (! empty($errors)) {
            return $this->failValidation($request, $data, $errors);
        }

        $package = $this->ticketRepo->find((int) ($data['ticket_package_id'] ?? 0));

        if (! $package || ! $package['is_active']) {
            $errors['ticket_package_id'] = ['The selected ticket package is not available.'];

            return $this->failValidation($request, $data, $errors);
        }

        try {
            $result       = $this->registrationService->createOrResume($data);
            $outcome      = $result['outcome'];
            $registration = $result['registration'];
            $code         = $registration['registration_code'];

            // Already has a confirmed payment — do not create a duplicate and do
            // not expose the existing code/details (passwordless = email is not proof
            // of ownership). Steer the applicant to recover via email/support.
            if ($outcome === 'blocked') {
                $msg = 'You are already registered with this email or phone, and your payment is confirmed. '
                     . 'Please check your inbox for your registration code, or contact support if you need help.';

                if ($request->wantsJson()) {
                    return Response::json(['success' => false, 'already_registered' => true, 'message' => $msg], 409);
                }

                $this->session->set('_register_notice', ['type' => 'blocked', 'message' => $msg]);
                $this->session->set('_old_input', ['email' => $data['email'] ?? '', 'phone' => $data['phone'] ?? '']);

                return Response::redirect('/register');
            }

            // created or resumed → proceed to payment with the (single) record.
            $this->session->forget('_old_input');
            $this->session->forget('_errors');
            $this->session->forget('_register_notice');

            if ($outcome === 'resumed') {
                $this->session->set('_payment_notice', 'We found your existing registration and restored it — just complete your payment below.');
            }

            if ($request->wantsJson()) {
                return Response::json([
                    'success' => true,
                    'outcome' => $outcome,
                    'message' => $outcome === 'resumed' ? 'Existing registration restored.' : 'Registration created successfully.',
                    'data'    => ['registration_code' => $code, 'redirect' => url('/payment/' . $code)],
                ]);
            }

            return Response::redirect('/payment/' . $code);
        } catch (\RuntimeException $e) {
            // Business rule failure (e.g. package unavailable).
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => $e->getMessage()], 422);
            }

            $this->session->set('_old_input', $data);
            $this->session->set('_errors', ['general' => [$e->getMessage()]]);

            return Response::redirect('/register');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Registration failed. Please try again.'], 500);
            }

            $this->session->set('_old_input', $data);
            $this->session->set('_errors', ['general' => ['Registration failed. Please try again.']]);

            return Response::redirect('/register');
        }
    }

    /**
     * @param array<string,mixed>        $data
     * @param array<string,array<string>> $errors
     */
    private function failValidation(Request $request, array $data, array $errors): Response
    {
        if ($request->wantsJson()) {
            return Response::json(['success' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
        }

        $this->session->set('_old_input', $data);
        $this->session->set('_errors', $errors);

        return Response::redirect('/register');
    }

    /** POST /register/check-duplicate */
    public function checkDuplicate(Request $request): Response
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        $phone = trim((string) $request->input('phone', ''));

        $inspection = $this->registrationService->inspect($email, $phone);

        // Do NOT leak the registration code here — email/phone is not proof of
        // ownership. The frontend only needs to know whether to show a resume
        // hint (unpaid) or an "already registered" notice (paid).
        return Response::json([
            'exists'  => $inspection['exists'],
            'outcome' => $inspection['outcome'], // none | resumable | blocked
            'matched' => $inspection['matched'],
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

        $isPaid = in_array($registration['status'], ['paid', 'checked_in'], true);

        // Only show WhatsApp community link for paid/checked_in attendees
        $showWhatsAppCommunity = $isPaid && ! empty($settings['whatsapp_group_url']);

        // Surface the successful transaction's reference and paid-at timestamp.
        $payment   = $this->paymentRepo->findLatestForRegistration((int) $registration['id']);
        $paidAt    = ($payment && ($payment['status'] ?? '') === 'success' && ! empty($payment['paid_at']))
            ? date('M j, Y · g:i A', strtotime((string) $payment['paid_at']))
            : null;
        $reference = ($payment && ($payment['status'] ?? '') === 'success')
            ? (string) ($payment['reference'] ?? '')
            : '';

        return Response::html($this->view->render('pages/registration/success', [
            'pageTitle'             => 'Registration Confirmed | Faith & Fitness Rally Lagos',
            'registration'          => $registration,
            'isPaid'                => $isPaid,
            'transactionReference'  => $reference,
            'paymentDate'           => $paidAt,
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
