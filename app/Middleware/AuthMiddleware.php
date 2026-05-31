<?php

declare(strict_types=1);

namespace FaithFitness\Middleware;

use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;

final class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly Session $session,
    ) {
    }

    public function handle(Request $request, callable $next): Response
    {
        if (! $this->session->get('admin_user_id')) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Unauthenticated.'], 401);
            }

            return Response::redirect('/admin/login');
        }

        return $next($request);
    }
}
