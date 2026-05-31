<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\AuditLogRepository;
use FaithFitness\Repositories\UserRepository;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class AuditLogController
{
    public function __construct(
        private readonly View               $view,
        private readonly Session            $session,
        private readonly AuditLogRepository $repo,
        private readonly UserRepository     $userRepo,
    ) {
    }

    public function index(Request $request): Response
    {
        $filters = [
            'user_id'   => $request->input('user_id', ''),
            'action'    => $request->input('action', ''),
            'date_from' => $request->input('date_from', ''),
            'date_to'   => $request->input('date_to', ''),
        ];
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = per_page($request->input('per_page', 50), 50);
        $result  = $this->repo->list($filters, $page, $perPage);

        return Response::html($this->view->render('admin/audit-logs/index', [
            'pageTitle' => 'Audit Logs | Admin',
            'items'     => $result['items'],
            'total'     => $result['total'],
            'page'      => $page,
            'perPage'   => $perPage,
            'filters'   => $filters,
            'users'     => $this->userRepo->all(),
            'adminRole' => $this->session->get('admin_role'),
        ], 'layouts/admin'));
    }
}
