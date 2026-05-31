<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Services\PaymentService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\View;

final class PaymentController
{
    public function __construct(
        private readonly View                    $view,
        private readonly Config                  $config,
        private readonly PaymentService          $paymentService,
        private readonly RegistrationRepository  $registrationRepo,
        private readonly PaymentRepository       $paymentRepo,
        private readonly EventSettingsRepository $settingsRepo,
    ) {
    }

    /** GET /payment/{registrationCode} */
    public function show(Request $request, string $registrationCode): Response
    {
        $registration = $this->registrationRepo->findByCode($registrationCode);

        if (! $registration) {
            return Response::redirect('/');
        }

        $payments = $this->paymentRepo->allForRegistration((int) $registration['id']);
        $settings = $this->settingsRepo->first() ?? [];

        $gateway = $this->config->get('payment.default', 'paystack');

        return Response::html($this->view->render('pages/payment/show', [
            'pageTitle'             => 'Complete Payment | Faith & Fitness Rally Lagos',
            'registration'          => $registration,
            'payments'              => $payments,
            'gateway'               => $gateway,
            'eventName'             => $settings['event_name'] ?? 'Faith & Fitness Rally Lagos',
            'contactPhone'          => $settings['contact_phone'] ?? $this->config->get('app.contact.phone'),
            'contactEmail'          => $settings['contact_email'] ?? $this->config->get('app.contact.email'),
            'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
        ], 'layouts/public'));
    }

    /** POST /payment/initialize */
    public function initialize(Request $request): Response
    {
        $code = trim($request->input('registration_code', ''));

        if ($code === '') {
            return Response::json(['success' => false, 'message' => 'Registration code is required.'], 400);
        }

        try {
            $result = $this->paymentService->initialize($code);

            if (! $result->success || $result->authorizationUrl === '') {
                $message = $result->errorMessage !== ''
                    ? $result->errorMessage
                    : 'We could not start your payment. Please try again or contact support.';

                if ($request->wantsJson()) {
                    return Response::json(['success' => false, 'message' => $message], 502);
                }

                return Response::redirect('/payment/' . $code . '?error=' . urlencode($message));
            }

            return Response::redirect($result->authorizationUrl);
        } catch (\RuntimeException $e) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => $e->getMessage()], 400);
            }

            return Response::redirect('/payment/' . $code . '?error=' . urlencode($e->getMessage()));
        }
    }

    /** GET /payment/callback */
    public function callback(Request $request): Response
    {
        $reference = trim($request->input('reference', '') ?: $request->input('trxref', ''));

        if ($reference === '') {
            return Response::redirect('/?error=invalid_callback');
        }

        $result = $this->paymentService->handleCallback($reference);

        if ($result->isTimeout) {
            $payment = $this->paymentRepo->findByReference($reference);

            return Response::html($this->view->render('pages/payment/timeout', [
                'pageTitle'             => 'Payment Pending | Faith & Fitness Rally Lagos',
                'reference'             => $reference,
                'registrationCode'      => $payment['registration_code'] ?? '',
                'contactPhone'          => $this->config->get('app.contact.phone'),
                'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
            ], 'layouts/public'));
        }

        if ($result->isPaid()) {
            $payment = $this->paymentRepo->findByReference($reference);

            return Response::redirect('/registration/success/' . ($payment['registration_code'] ?? ''));
        }

        // Payment failed — redirect to payment page with error
        $payment = $this->paymentRepo->findByReference($reference);
        $code    = $payment['registration_code'] ?? '';

        return Response::redirect('/payment/' . $code . '?payment_failed=1');
    }
}
