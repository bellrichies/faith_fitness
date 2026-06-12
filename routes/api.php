<?php

declare(strict_types=1);

use FaithFitness\Controllers\HomeController;
use FaithFitness\Controllers\SelfieFrameController;
use FaithFitness\Support\Router;

return static function (Router $router): void {
    $router->get('/api/health', [HomeController::class, 'health']);

    // ── Selfie Frame API ──────────────────────────────────────────
    $router->get('/api/selfie-frame/config',   [SelfieFrameController::class, 'config']);
    $router->post('/api/selfie-frame/events',  [SelfieFrameController::class, 'recordEvent']);
};
