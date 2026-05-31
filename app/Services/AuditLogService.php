<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\AuditLogRepository;
use FaithFitness\Support\Logger;
use FaithFitness\Support\Request;

final class AuditLogService
{
    public function __construct(
        private readonly AuditLogRepository $repo,
        private readonly Logger             $logger,
    ) {
    }

    /**
     * @param array<string, mixed> $metadata
     */
    public function log(
        ?int    $userId,
        string  $action,
        ?string $entityType = null,
        ?int    $entityId = null,
        array   $metadata = [],
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): void {
        try {
            $this->repo->create([
                'user_id'     => $userId,
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'ip_address'  => $ipAddress,
                'user_agent'  => $userAgent ? substr($userAgent, 0, 255) : null,
                'metadata'    => ! empty($metadata) ? json_encode($metadata) : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Audit log failures must not break the primary operation
            $this->logger->error('Audit log write failed.', ['action' => $action, 'error' => $e->getMessage()]);
        }
    }

    public function logFromRequest(
        Request $request,
        ?int    $userId,
        string  $action,
        ?string $entityType = null,
        ?int    $entityId = null,
        array   $metadata = []
    ): void {
        $this->log(
            $userId,
            $action,
            $entityType,
            $entityId,
            $metadata,
            $request->ip(),
            $request->userAgent()
        );
    }
}
