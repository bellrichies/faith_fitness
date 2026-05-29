<?php

declare(strict_types=1);

namespace FaithFitness\Middleware;

use FaithFitness\Support\Request;
use FaithFitness\Support\Response;

final class CsrfMiddleware implements MiddlewareInterface
{
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public function handle(Request $request, callable $next): Response
    {
        if (in_array($request->method(), self::SAFE_METHODS, true)) {
            return $next($request);
        }

        $sessionToken = $_SESSION['_csrf_token'] ?? '';
        $submittedToken = $request->input('_csrf_token', $request->header('x-csrf-token', ''));

        if (! is_string($sessionToken) || ! is_string($submittedToken) || ! hash_equals($sessionToken, $submittedToken)) {
            if ($request->wantsJson()) {
                return Response::json([
                    'success' => false,
                    'message' => 'Your session expired. Please refresh and try again.',
                ], 419);
            }

            return Response::html('Your session expired. Please refresh and try again.', 419);
        }

        return $next($request);
    }
}
