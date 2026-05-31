<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\SponsorEnquiryRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class SponsorController
{
    public function __construct(
        private readonly View                     $view,
        private readonly Session                  $session,
        private readonly SponsorEnquiryRepository $repo,
        private readonly AuditLogService          $auditLog,
    ) {
    }

    public function index(Request $request): Response
    {
        $filters = [
            'status'        => $request->input('status', ''),
            'interest_type' => $request->input('interest_type', ''),
        ];
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = per_page($request->input('per_page', 20), 20);
        $result  = $this->repo->list($filters, $page, $perPage);

        return Response::html($this->view->render('admin/sponsors/index', [
            'pageTitle' => 'Sponsor Enquiries | Admin',
            'items'     => $result['items'],
            'total'     => $result['total'],
            'page'      => $page,
            'perPage'   => $perPage,
            'filters'   => $filters,
            'adminRole' => $this->session->get('admin_role'),
        ], 'layouts/admin'));
    }

    public function updateStatus(Request $request, string $id): Response
    {
        $allowed = ['new', 'contacted', 'converted', 'closed'];
        $status  = $request->input('status', '');

        if (in_array($status, $allowed, true)) {
            $this->repo->updateStatus((int) $id, $status);
            $this->auditLog->logFromRequest(
                $request,
                $this->session->get('admin_user_id'),
                'sponsor_enquiry.status_updated',
                'sponsor_enquiry',
                (int) $id,
                ['status' => $status]
            );
        }

        return Response::redirect('/admin/sponsors');
    }
}
