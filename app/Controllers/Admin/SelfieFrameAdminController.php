<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\SelfieFrameCampaignTextRepository;
use FaithFitness\Repositories\SelfieFrameSettingsRepository;
use FaithFitness\Repositories\SelfieFrameTemplateRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Services\SelfieFrameAnalyticsService;
use FaithFitness\Services\SelfieFrameTemplateService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class SelfieFrameAdminController
{
    public function __construct(
        private readonly View                              $view,
        private readonly Session                           $session,
        private readonly SelfieFrameSettingsRepository     $settingsRepo,
        private readonly SelfieFrameTemplateRepository     $templateRepo,
        private readonly SelfieFrameCampaignTextRepository $campaignTextRepo,
        private readonly SelfieFrameTemplateService        $templateService,
        private readonly SelfieFrameAnalyticsService       $analyticsService,
        private readonly AuditLogService                   $auditLog,
    ) {
    }

    /** GET /admin/selfie-frame */
    public function index(Request $request): Response
    {
        return Response::html($this->view->render('admin/selfie-frame/index', [
            'pageTitle'     => 'Selfie Frame Generator | Admin',
            'adminRole'     => $this->session->get('admin_role'),
            'adminName'     => $this->session->get('admin_name'),
            'settings'      => $this->settingsRepo->first() ?? [],
            'templates'     => $this->templateRepo->all(),
            'campaignTexts' => $this->campaignTextRepo->all(),
            'analytics'     => $this->analyticsService->getDashboardStats(),
            'success'       => $this->session->flash('_success'),
            'error'         => $this->session->flash('_error'),
        ], 'layouts/admin'));
    }

    /** PUT /admin/selfie-frame/settings (routed via POST with _method override) */
    public function updateSettings(Request $request): Response
    {
        $data = [
            'is_enabled'           => (int) (bool) $request->input('is_enabled', 0),
            'event_date'           => substr(trim((string) $request->input('event_date', '')), 0, 255),
            'event_venue'          => substr(trim((string) $request->input('event_venue', '')), 0, 500),
            'website_url'          => substr(trim((string) $request->input('website_url', '')), 0, 255),
            'default_campaign_text' => substr(trim((string) $request->input('default_campaign_text', '')), 0, 255),
            'allow_text_selection' => (int) (bool) $request->input('allow_text_selection', 1),
        ];

        $this->settingsRepo->updateOrCreate($data);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.settings.updated',
            'selfie_frame_settings',
            null,
            ['fields' => array_keys($data)]
        );

        $this->session->set('_success', 'Settings saved successfully.');
        return Response::redirect('/admin/selfie-frame');
    }

    /** POST /admin/selfie-frame/templates */
    public function uploadTemplate(Request $request): Response
    {
        $name = substr(trim((string) $request->input('name', '')), 0, 150);

        if ($name === '') {
            $this->session->set('_error', 'Template name is required.');
            return Response::redirect('/admin/selfie-frame');
        }

        $file   = $_FILES['overlay'] ?? [];
        $result = $this->templateService->uploadTemplate(
            $file,
            $name,
            (int) $this->session->get('admin_user_id', 0)
        );

        if (! $result['success']) {
            $this->session->set('_error', $result['message']);
            return Response::redirect('/admin/selfie-frame');
        }

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.template.uploaded',
            'selfie_frame_template',
            $result['id']
        );

        $this->session->set('_success', $result['message']);
        return Response::redirect('/admin/selfie-frame');
    }

    /** POST /admin/selfie-frame/templates/{id}/activate */
    public function activateTemplate(Request $request, string $id): Response
    {
        $success = $this->templateService->activateTemplate((int) $id);

        if (! $success) {
            $this->session->set('_error', 'Template not found.');
            return Response::redirect('/admin/selfie-frame');
        }

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.template.activated',
            'selfie_frame_template',
            (int) $id
        );

        $this->session->set('_success', 'Frame template activated.');
        return Response::redirect('/admin/selfie-frame');
    }

    /** POST /admin/selfie-frame/templates/{id}/delete */
    public function deleteTemplate(Request $request, string $id): Response
    {
        $success = $this->templateService->deleteTemplate((int) $id);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.template.deleted',
            'selfie_frame_template',
            (int) $id
        );

        $this->session->set(
            $success ? '_success' : '_error',
            $success ? 'Template deleted.' : 'Template not found.'
        );
        return Response::redirect('/admin/selfie-frame');
    }

    /** POST /admin/selfie-frame/campaign-texts */
    public function storeCampaignText(Request $request): Response
    {
        $text = substr(trim((string) $request->input('text', '')), 0, 255);

        if ($text === '') {
            $this->session->set('_error', 'Campaign text cannot be empty.');
            return Response::redirect('/admin/selfie-frame');
        }

        $maxSort = $this->campaignTextRepo->all();
        $nextSort = count($maxSort) > 0
            ? ((int) max(array_column($maxSort, 'sort_order'))) + 1
            : 0;

        $this->campaignTextRepo->create($text, $nextSort);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.campaign_text.created',
            'selfie_frame_campaign_text',
            null
        );

        $this->session->set('_success', 'Campaign text added.');
        return Response::redirect('/admin/selfie-frame');
    }

    /** POST /admin/selfie-frame/campaign-texts/{id} */
    public function updateCampaignText(Request $request, string $id): Response
    {
        $existing = $this->campaignTextRepo->findById((int) $id);
        if (! $existing) {
            $this->session->set('_error', 'Campaign text not found.');
            return Response::redirect('/admin/selfie-frame');
        }

        $data = [];

        if ($request->input('text') !== null) {
            $data['text'] = substr(trim((string) $request->input('text')), 0, 255);
        }
        if ($request->input('is_active') !== null) {
            $data['is_active'] = (int) (bool) $request->input('is_active');
        }
        if ($request->input('sort_order') !== null) {
            $data['sort_order'] = (int) $request->input('sort_order');
        }

        if (! empty($data)) {
            $this->campaignTextRepo->update((int) $id, $data);
        }

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.campaign_text.updated',
            'selfie_frame_campaign_text',
            (int) $id
        );

        $this->session->set('_success', 'Campaign text updated.');
        return Response::redirect('/admin/selfie-frame');
    }

    /** POST /admin/selfie-frame/campaign-texts/{id}/delete */
    public function deleteCampaignText(Request $request, string $id): Response
    {
        $this->campaignTextRepo->delete((int) $id);

        $this->auditLog->logFromRequest(
            $request,
            $this->session->get('admin_user_id'),
            'selfie_frame.campaign_text.deleted',
            'selfie_frame_campaign_text',
            (int) $id
        );

        $this->session->set('_success', 'Campaign text deleted.');
        return Response::redirect('/admin/selfie-frame');
    }
}
