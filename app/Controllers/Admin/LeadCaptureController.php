<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\LeadCaptureRepository;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class LeadCaptureController
{
    public function __construct(
        private readonly View                   $view,
        private readonly Session                $session,
        private readonly LeadCaptureRepository  $repo,
    ) {
    }

    public function index(Request $request): Response
    {
        $filters = [
            'date_from' => $request->input('date_from', ''),
            'date_to'   => $request->input('date_to', ''),
        ];
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = per_page($request->input('per_page', 50), 50);
        $result  = $this->repo->list($filters, $page, $perPage);

        return Response::html($this->view->render('admin/leads/index', [
            'pageTitle' => 'Lead Captures | Admin',
            'items'     => $result['items'],
            'total'     => $result['total'],
            'page'      => $page,
            'perPage'   => $perPage,
            'filters'   => $filters,
            'adminRole' => $this->session->get('admin_role'),
        ], 'layouts/admin'));
    }
}
