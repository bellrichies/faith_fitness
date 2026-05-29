<?php

declare(strict_types=1);

namespace FaithFitness\Middleware;

use FaithFitness\Support\Config;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;

final class SecurityHeadersMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly Config $config)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        $response = $next($request)
            ->withHeader('X-Frame-Options', 'SAMEORIGIN')
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        if ((bool) $this->config->get('app.force_https', false)) {
            $response = $response->withHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
