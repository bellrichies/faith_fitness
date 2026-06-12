<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Services\SelfieFrameAnalyticsService;
use FaithFitness\Services\SelfieFrameConfigService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class SelfieFrameController
{
    public function __construct(
        private readonly View                      $view,
        private readonly Config                    $config,
        private readonly Session                   $session,
        private readonly SelfieFrameConfigService  $configService,
        private readonly SelfieFrameAnalyticsService $analyticsService,
    ) {
    }

    /** GET /selfie-frame */
    public function show(Request $_request): Response
    {
        $scriptPath = public_path('assets/js/selfie-frame.js');
        $scriptUrl = asset('assets/js/selfie-frame.js')
            . '?v=' . (is_file($scriptPath) ? (string) filemtime($scriptPath) : (string) time());

        return Response::html($this->view->render('pages/selfie-frame', [
            'pageTitle'             => 'Create Your Selfie Frame | Faith & Fitness Rally Lagos',
            'metaDescription'       => 'Upload your photo, generate your official Faith & Fitness Rally frame, and share it with your friends.',
            'canonicalUrl'          => url('/selfie-frame'),
            'contactPhone'          => $this->config->get('app.contact.phone'),
            'contactEmail'          => $this->config->get('app.contact.email'),
            'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
            'pageStyles'            => $this->inlineStyles(),
            'pageBodyScripts'       => implode("\n", [
                '<script src="' . e($scriptUrl) . '" defer></script>',
                $this->scriptLoadFallback(),
            ]),
        ], 'layouts/public'));
    }

    private function inlineStyles(): string
    {
        return <<<'CSS'
#sf-main .hidden { display:none !important; }
#sf-wizard { flex-direction:column; gap:1.5rem; }
#sf-wizard:not(.hidden) { display:flex; }
#sf-step-text, #sf-step-upload, #sf-step-crop, #sf-step-preview { display:none; }
#sf-step-text.sf-active, #sf-step-upload.sf-active, #sf-step-crop.sf-active, #sf-step-preview.sf-active { display:block; }
.sf-step-indicator { display:flex; gap:.5rem; margin-bottom:1.5rem; }
.sf-step-dot { width:10px; height:10px; border-radius:50%; background:#D1FAE5; transition:background .2s; }
.sf-step-dot.active { background:#22C55E; }
.sf-step-dot.done { background:#16A34A; }
#sf-crop-area { position:relative; max-height:360px; overflow:hidden; background:#111; border-radius:12px; }
#sf-crop-area img { display:block; max-width:100%; }
#sf-preview-canvas { max-width:100%; border-radius:12px; display:block; margin:0 auto; box-shadow:0 8px 40px rgba(0,0,0,.25); }
.sf-share-btn { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.2rem; border-radius:9999px; font-weight:700; font-size:.85rem; text-decoration:none; transition:all .15s; border:none; cursor:pointer; }
.sf-share-wa  { background:#25D366; color:#fff; }
.sf-share-fb  { background:#1877F2; color:#fff; }
.sf-share-x   { background:#000; color:#fff; }
.sf-share-ig  { background:linear-gradient(135deg,#405DE6,#5851DB,#833AB4,#C13584,#E1306C,#FD1D1D); color:#fff; }
.sf-share-btn:hover { opacity:.88; transform:translateY(-1px); }
.sf-upload-zone { border:2px dashed #D1D5DB; border-radius:16px; padding:3rem 1.5rem; text-align:center; cursor:pointer; transition:all .2s; background:#FAFAFA; }
.sf-upload-zone:hover, .sf-upload-zone.drag-over { border-color:#22C55E; background:#F0FDF4; }
.sf-disabled-banner { background:#FEF3C7; border:1px solid #FCD34D; border-radius:12px; padding:1.25rem 1.5rem; text-align:center; }
CSS;
    }

    private function scriptLoadFallback(): string
    {
        return <<<'HTML'
<script>
window.setTimeout(function () {
    if (window.FaithFitnessSelfieFrameBooted) return;

    var loading = document.getElementById('sf-loading');
    var wizard = document.getElementById('sf-wizard');
    var error = document.getElementById('sf-config-error');
    var message = document.getElementById('sf-config-error-msg');

    if (loading) loading.classList.add('hidden');
    if (wizard) wizard.classList.add('hidden');
    if (message) {
        message.textContent = 'The generator script did not load. Please refresh the page or check that /assets/js/selfie-frame.js is deployed.';
    }
    if (error) error.classList.remove('hidden');
}, 5000);
</script>
HTML;
    }

    /** GET /api/selfie-frame/config */
    public function config(Request $_request): Response
    {
        // Config is read-only — release the session lock immediately so concurrent
        // requests (e.g. the analytics POST that fires at the same time) are not blocked.
        $this->session->close();

        try {
            $cfg = $this->configService->buildPublicConfig();
            return Response::json(['success' => true, 'data' => $cfg]);
        } catch (\Throwable) {
            return Response::json(['success' => false, 'message' => 'Configuration unavailable.'], 503);
        }
    }

    /** POST /api/selfie-frame/events */
    public function recordEvent(Request $request): Response
    {
        // Read the session UUID then release the lock so other concurrent requests
        // (e.g. the config GET) are not blocked while we do the database write.
        $sessionUuid = $this->resolveSessionUuid();
        $this->session->close();

        try {
            $result = $this->analyticsService->record($request, $sessionUuid);

            if (! $result['success']) {
                return Response::json(['success' => false, 'message' => $result['message']], 422);
            }

            return Response::json(['success' => true]);
        } catch (\Throwable) {
            return Response::json(['success' => false, 'message' => 'Event recording failed.'], 500);
        }
    }

    private function resolveSessionUuid(): string
    {
        $key = '_sf_session_uuid';
        $uuid = $this->session->get($key);

        if (! $uuid) {
            $uuid = \sprintf(
                '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000,
                mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
            $this->session->set($key, $uuid);
        }

        return (string) $uuid;
    }
}
