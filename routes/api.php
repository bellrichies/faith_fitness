<?php

declare(strict_types=1);

use FaithFitness\Controllers\HomeController;
use FaithFitness\Support\Router;

return static function (Router $router): void {
    $router->get('/api/health', [HomeController::class, 'health']);
};
