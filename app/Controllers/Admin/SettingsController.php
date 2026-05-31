<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class SettingsController
{
    public function __construct(
        private readonly View                    $view,
        private readonly Session                 $session,
        private readonly EventSettingsRepository $settingsRepo,
        private readonly AuditLogService         $auditLog,
    ) {
    }

    public function index(Request $request): Response
    {
        return Response::html($this->view->render('admin/settings/index', [
            'pageTitle' => 'Event Settings | Admin',
            'settings'  => $this->settingsRepo->first() ?? [],
            'adminRole' => $this->session->get('admin_role'),
            'success'   => $this->session->flash('_success'),
        ], 'layouts/admin'));
    }

    public function update(Request $request): Response
    {
        $allowed = ['event_name', 'tagline', 'description', 'event_date', 'event_time', 'venue',
                    'contact_phone', 'contact_email', 'whatsapp_group_url', 'capacity', 'sales_status'];
        $data = [];
        foreach ($allowed as $field) {
            $val = $request->input($field);
            if ($val !== null) {
                $data[$field] = $val === '' ? null : $val;
            }
        }

        $this->settingsRepo->update($data);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'settings.updated',
            'event_settings',
            null,
            ['fields' => array_keys($data)]
        );

        $this->session->set('_success', 'Settings saved successfully.');

        return Response::redirect('/admin/settings');
    }
}
