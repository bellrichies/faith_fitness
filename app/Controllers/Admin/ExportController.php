<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\LeadCaptureRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;

final class ExportController
{
    public function __construct(
        private readonly Session                 $session,
        private readonly RegistrationRepository  $registrationRepo,
        private readonly LeadCaptureRepository   $leadRepo,
        private readonly AuditLogService         $auditLog,
    ) {
    }

    /** GET /admin/export/registrations.csv */
    public function registrations(Request $request): Response
    {
        $role            = $this->session->get('admin_role');
        $includeSensitive = in_array($role, ['super_admin', 'event_manager'], true);

        $filters = [
            'status'    => $request->input('status', ''),
            'date_from' => $request->input('date_from', ''),
            'date_to'   => $request->input('date_to', ''),
        ];

        $rows = $this->registrationRepo->exportAll($filters, $includeSensitive);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'export.registrations',
            'registration',
            null,
            ['role' => $role, 'include_sensitive' => $includeSensitive, 'count' => count($rows)]
        );

        return $this->streamCsv('registrations-' . date('Y-m-d') . '.csv', $rows);
    }

    /** GET /admin/leads/export.csv */
    public function leads(Request $request): Response
    {
        $filters = [
            'date_from' => $request->input('date_from', ''),
            'date_to'   => $request->input('date_to', ''),
        ];

        $rows = $this->leadRepo->exportAll($filters);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'export.leads',
            'lead_capture',
            null,
            ['count' => count($rows)]
        );

        return $this->streamCsv('leads-' . date('Y-m-d') . '.csv', $rows);
    }

    private function streamCsv(string $filename, array $rows): Response
    {
        if (empty($rows)) {
            $csv = "No data available\n";
        } else {
            $output  = fopen('php://temp', 'r+');
            fputcsv($output, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($output, array_map(fn ($v) => is_null($v) ? '' : (string) $v, array_values($row)));
            }
            rewind($output);
            $csv = stream_get_contents($output);
            fclose($output);
        }

        return Response::html((string) $csv)
            ->withHeader('Content-Type', 'text/csv; charset=utf-8')
            ->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->withHeader('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
