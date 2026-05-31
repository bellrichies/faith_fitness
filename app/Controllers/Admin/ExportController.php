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

        return $this->streamCsv('registrations-' . date('Y-m-d_His') . '.csv', $rows);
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

        return $this->streamCsv('leads-' . date('Y-m-d_His') . '.csv', $rows);
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    private function streamCsv(string $filename, array $rows): Response
    {
        $output = fopen('php://temp', 'r+');

        if (empty($rows)) {
            // Still return a valid (empty) CSV with a header note rather than an error.
            fputcsv($output, ['No records matched the selected filters']);
        } else {
            fputcsv($output, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($output, array_map(
                    static fn ($v) => $v === null ? '' : (string) $v,
                    array_values($row)
                ));
            }
        }

        rewind($output);
        // Prepend a UTF-8 BOM so Excel renders ₦, accents, etc. correctly.
        $csv = "\xEF\xBB\xBF" . stream_get_contents($output);
        fclose($output);

        return Response::html($csv)
            ->withHeader('Content-Type', 'text/csv; charset=utf-8')
            ->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->withHeader('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->withHeader('Pragma', 'no-cache')
            ->withHeader('X-Content-Type-Options', 'nosniff');
    }
}
