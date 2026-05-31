<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class PaymentController
{
    public function __construct(
        private readonly View              $view,
        private readonly Session           $session,
        private readonly PaymentRepository $repo,
    ) {
    }

    public function index(Request $request): Response
    {
        $filters = ['status' => $request->input('status', ''), 'gateway' => $request->input('gateway', '')];
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = per_page($request->input('per_page', 20), 20);
        $result  = $this->repo->list($filters, $page, $perPage);

        return Response::html($this->view->render('admin/payments/index', [
            'pageTitle' => 'Payments | Admin',
            'items'     => $result['items'],
            'total'     => $result['total'],
            'page'      => $page,
            'perPage'   => $perPage,
            'filters'   => $filters,
            'adminRole' => $this->session->get('admin_role'),
        ], 'layouts/admin'));
    }
}
