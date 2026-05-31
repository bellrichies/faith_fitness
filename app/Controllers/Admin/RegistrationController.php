<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Database;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class RegistrationController
{
    public function __construct(
        private readonly View                    $view,
        private readonly Session                 $session,
        private readonly Database                $db,
        private readonly RegistrationRepository  $registrationRepo,
        private readonly PaymentRepository       $paymentRepo,
        private readonly TicketPackageRepository $ticketRepo,
        private readonly AuditLogService         $auditLog,
    ) {
    }

    /** GET /admin/registrations */
    public function index(Request $request): Response
    {
        $filters = [
            'search'    => $request->input('search', ''),
            'status'    => $request->input('status', ''),
            'package_id' => $request->input('package_id', ''),
            'date_from' => $request->input('date_from', ''),
            'date_to'   => $request->input('date_to', ''),
        ];
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = per_page($request->input('per_page', 20), 20);
        $result  = $this->registrationRepo->list($filters, $page, $perPage);

        return Response::html($this->view->render('admin/registrations/index', [
            'pageTitle'   => 'Registrations | Admin',
            'adminRole'   => $this->session->get('admin_role'),
            'items'       => $result['items'],
            'total'       => $result['total'],
            'page'        => $page,
            'perPage'     => $perPage,
            'filters'     => $filters,
            'packages'    => $this->ticketRepo->all(),
        ], 'layouts/admin'));
    }

    /** GET /admin/registrations/{id} */
    public function show(Request $request, string $id): Response
    {
        $role = $this->session->get('admin_role');
        $registration = $role === 'checkin_staff'
            ? $this->registrationRepo->findWithoutSensitiveFields((int) $id)
            : $this->registrationRepo->findWithSensitiveFields((int) $id);

        if (! $registration) {
            return Response::redirect('/admin/registrations');
        }

        $payments = $this->paymentRepo->allForRegistration((int) $registration['id']);

        return Response::html($this->view->render('admin/registrations/show', [
            'pageTitle'    => 'Registration Detail | Admin',
            'registration' => $registration,
            'payments'     => $payments,
            'adminRole'    => $role,
        ], 'layouts/admin'));
    }

    /** POST /admin/registrations/{id}/status */
    public function updateStatus(Request $request, string $id): Response
    {
        $allowedStatuses = ['pending_payment', 'paid', 'failed', 'cancelled'];
        $status = $request->input('status', '');

        if (! in_array($status, $allowedStatuses, true)) {
            return Response::redirect('/admin/registrations/' . $id);
        }

        $this->registrationRepo->updateStatus((int) $id, $status);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'registration.status_updated',
            'registration',
            (int) $id,
            ['status' => $status]
        );

        return Response::redirect('/admin/registrations/' . $id);
    }

    /** POST /admin/registrations/{id}/check-in */
    public function checkIn(Request $request, string $id): Response
    {
        $registration = $this->registrationRepo->find((int) $id);

        if (! $registration || ! in_array($registration['status'], ['paid'], true)) {
            return Response::redirect('/admin/registrations/' . $id);
        }

        $this->registrationRepo->markCheckedIn((int) $id);

        $this->db->query(
            'INSERT INTO check_in_logs (registration_id, checked_in_by, checked_in_at, method) VALUES (?, ?, NOW(), ?)',
            [(int) $id, $this->session->get('admin_user_id'), 'manual']
        );

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'registration.checked_in',
            'registration',
            (int) $id
        );

        return Response::redirect('/admin/registrations/' . $id);
    }
}
