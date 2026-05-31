<?php

declare(strict_types=1);

namespace FaithFitness\Middleware;

use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;

final class RoleMiddleware implements MiddlewareInterface
{
    /** @param array<string> $allowedRoles */
    public function __construct(
        private readonly Session $session,
        private readonly array   $allowedRoles = ['super_admin', 'event_manager'],
    ) {
    }

    public function handle(Request $request, callable $next): Response
    {
        $role = $this->session->get('admin_role', '');

        if (! in_array($role, $this->allowedRoles, true)) {
            if ($request->wantsJson()) {
                return Response::json(['success' => false, 'message' => 'Unauthorized.'], 403);
            }

            return Response::redirect('/admin/dashboard');
        }

        return $next($request);
    }
}
