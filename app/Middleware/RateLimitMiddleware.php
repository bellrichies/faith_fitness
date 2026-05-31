<?php

declare(strict_types=1);

namespace FaithFitness\Middleware;

use FaithFitness\Repositories\RateLimitRepository;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;

final class RateLimitMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly RateLimitRepository $repo,
        private readonly int                 $maxAttempts = 10,
        private readonly int                 $windowSeconds = 60,
    ) {
    }

    public function handle(Request $request, callable $next): Response
    {
        $key   = hash('sha256', $request->path() . '|' . $request->ip());
        $count = $this->repo->increment($key, $this->windowSeconds);

        if ($count > $this->maxAttempts) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Too many requests. Please try again later.'], 429);
            }

            return Response::html('<p style="font-family:sans-serif;padding:2rem">Too many requests. Please try again later.</p>', 429);
        }

        return $next($request);
    }
}
