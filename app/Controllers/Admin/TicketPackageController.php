<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class TicketPackageController
{
    public function __construct(
        private readonly View                    $view,
        private readonly Session                 $session,
        private readonly TicketPackageRepository $repo,
        private readonly AuditLogService         $auditLog,
    ) {
    }

    public function index(Request $request): Response
    {
        return Response::html($this->view->render('admin/tickets/index', [
            'pageTitle' => 'Ticket Packages | Admin',
            'packages'  => $this->repo->all(),
            'adminRole' => $this->session->get('admin_role'),
            'success'   => $this->session->flash('_success'),
        ], 'layouts/admin'));
    }

    public function store(Request $request): Response
    {
        $data = $this->sanitizePackageData($request);
        $id   = $this->repo->create($data);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'ticket_package.created', 'ticket_package', $id);
        $this->session->set('_success', 'Ticket package created.');

        return Response::redirect('/admin/tickets');
    }

    public function update(Request $request, string $id): Response
    {
        $data = $this->sanitizePackageData($request);
        $this->repo->update((int) $id, $data);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'ticket_package.updated', 'ticket_package', (int) $id);
        $this->session->set('_success', 'Ticket package updated.');

        return Response::redirect('/admin/tickets');
    }

    public function toggle(Request $request, string $id): Response
    {
        $pkg    = $this->repo->find((int) $id);
        $active = ! ($pkg['is_active'] ?? false);
        $this->repo->setActive((int) $id, $active);
        $action = $active ? 'ticket_package.activated' : 'ticket_package.deactivated';
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), $action, 'ticket_package', (int) $id);

        return Response::redirect('/admin/tickets');
    }

    private function sanitizePackageData(Request $request): array
    {
        return [
            'name'       => trim($request->input('name', '')),
            'slug'       => strtolower(trim($request->input('slug', ''))),
            'price'      => (float) $request->input('price', 0),
            'currency'   => 'NGN',
            'benefits'   => json_encode(array_filter(array_map('trim', explode("\n", $request->input('benefits', ''))))),
            'is_active'  => (int) (bool) $request->input('is_active', 1),
            'sort_order' => (int) $request->input('sort_order', 0),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    }
}
