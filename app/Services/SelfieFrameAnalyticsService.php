<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\SelfieFrameEventRepository;
use FaithFitness\Support\Request;

final class SelfieFrameAnalyticsService
{
    public function __construct(
        private readonly SelfieFrameEventRepository $eventRepo,
    ) {
    }

    /**
     * Record an analytics event from a public request.
     *
     * @return array{success:bool, message:string}
     */
    public function record(Request $request, string $sessionUuid): array
    {
        $eventType    = trim((string) $request->input('event_type', ''));
        $templateId   = $request->input('template_id') !== null ? (int) $request->input('template_id') : null;
        $campaignText = $request->input('campaign_text') !== null
            ? substr((string) $request->input('campaign_text'), 0, 255)
            : null;
        $source = $request->input('source') !== null
            ? substr((string) $request->input('source'), 0, 100)
            : null;

        if (! $this->eventRepo->isAllowedType($eventType)) {
            return ['success' => false, 'message' => 'Unknown event type.'];
        }

        $ip     = $request->ip();
        $ua     = $request->userAgent();
        $ipHash = $ip ? hash('sha256', $ip) : null;
        $uaHash = $ua ? hash('sha256', $ua) : null;

        $this->eventRepo->record([
            'session_uuid'    => $sessionUuid,
            'event_type'      => $eventType,
            'template_id'     => $templateId,
            'campaign_text'   => $campaignText,
            'source'          => $source,
            'ip_hash'         => $ipHash,
            'user_agent_hash' => $uaHash,
            'metadata'        => null,
        ]);

        return ['success' => true, 'message' => 'Event recorded.'];
    }

    /** @return array<string, mixed> */
    public function getDashboardStats(): array
    {
        $counts = $this->eventRepo->getCountsByType();

        $generated  = $counts['preview_generated'] ?? 0;
        $downloaded = $counts['download_clicked']  ?? 0;
        $registered = $counts['register_clicked']  ?? 0;

        $genToDownload = $generated > 0
            ? round(($downloaded / $generated) * 100, 1)
            : 0.0;

        $downloadToRegister = $downloaded > 0
            ? round(($registered / $downloaded) * 100, 1)
            : 0.0;

        return [
            'page_views'           => $counts['page_view']          ?? 0,
            'photos_uploaded'      => $counts['photo_uploaded']      ?? 0,
            'frames_generated'     => $counts['preview_generated']   ?? 0,
            'downloads'            => $counts['download_clicked']    ?? 0,
            'shares'               => $counts['share_clicked']       ?? 0,
            'register_clicks'      => $counts['register_clicked']    ?? 0,
            'gen_to_download_pct'  => $genToDownload,
            'download_to_reg_pct'  => $downloadToRegister,
        ];
    }
}
