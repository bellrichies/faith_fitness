<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Services\LeadCaptureService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;
use FaithFitness\Validation\LeadCaptureRequestValidator;

final class LeadCaptureController
{
    public function __construct(
        private readonly View                      $view,
        private readonly Config                    $config,
        private readonly LeadCaptureService        $service,
        private readonly EventSettingsRepository   $settingsRepo,
        private readonly LeadCaptureRequestValidator $validator,
        private readonly Session                   $session,
    ) {
    }

    /** GET /pre-launch */
    public function show(Request $request): Response
    {
        $settings = $this->settingsRepo->first() ?? [];

        // Public visitors only see this page while the event is in pre-launch mode.
        // Logged-in admins may always preview it regardless of the current sales status.
        $isAdmin = (bool) $this->session->get('admin_user_id');

        if (($settings['sales_status'] ?? 'open') !== 'pre_launch' && ! $isAdmin) {
            return Response::redirect('/');
        }

        return Response::html($this->view->render('pages/pre-launch', [
            'pageTitle'             => 'Coming Soon | Faith & Fitness Rally Lagos',
            'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
            'isAdminPreview'        => $isAdmin && (($settings['sales_status'] ?? 'open') !== 'pre_launch'),
        ], 'layouts/public'));
    }

    /** POST /pre-launch */
    public function store(Request $request): Response
    {
        $data   = $request->all();
        $errors = $this->validator->validate($data);

        if (! empty($errors)) {
            return Response::json(['success' => false, 'message' => 'Please correct the form errors.', 'errors' => $errors], 422);
        }

        try {
            $this->service->store($data['email'], $data['whatsapp_number']);
        } catch (\Throwable) {
            // Silently swallow errors — never expose enumeration info
        }

        // Always return success to avoid enumeration
        return Response::json(['success' => true, 'message' => 'You are on the list!']);
    }
}
