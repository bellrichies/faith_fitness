<?php

declare(strict_types=1);

namespace FaithFitness\Middleware;

use FaithFitness\Support\Request;
use FaithFitness\Support\Response;

interface MiddlewareInterface
{
    /**
     * @param callable(Request): Response $next
     */
    public function handle(Request $request, callable $next): Response;
}
