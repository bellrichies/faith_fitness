<?php

declare(strict_types=1);

use FaithFitness\Controllers\HomeController;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Router;

return static function (Router $router): void {
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/health', [HomeController::class, 'health']);

    $router->post('/health', static fn (Request $request): Response => Response::json([
        'success' => true,
        'message' => 'POST routing is available.',
    ]));
};
