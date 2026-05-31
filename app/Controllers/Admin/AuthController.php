<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\UserRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;
use FaithFitness\Validation\AdminLoginRequestValidator;

final class AuthController
{
    public function __construct(
        private readonly View                     $view,
        private readonly Session                  $session,
        private readonly UserRepository           $userRepo,
        private readonly AuditLogService          $auditLog,
        private readonly AdminLoginRequestValidator $validator,
    ) {
    }

    /** GET /admin/login */
    public function showLogin(Request $request): Response
    {
        if ($this->session->get('admin_user_id')) {
            return Response::redirect('/admin/dashboard');
        }

        return Response::html($this->view->render('admin/auth/login', [
            'pageTitle' => 'Admin Login | Faith & Fitness Rally Lagos',
            'error'     => $this->session->flash('_login_error'),
            'old'       => $this->session->flash('_old_input'),
        ], null));
    }

    /** POST /admin/login */
    public function login(Request $request): Response
    {
        // Normalize credentials BEFORE validation so surrounding whitespace or
        // mixed-case emails (common with autofill) never trigger a false rejection.
        $email    = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');

        $errors = $this->validator->validate(['email' => $email, 'password' => $password]);

        if (! empty($errors)) {
            $this->session->set('_login_error', 'Please enter a valid email and password.');
            $this->session->set('_old_input', ['email' => $email]);

            return Response::redirect('/admin/login');
        }

        $user = $this->userRepo->findByEmail($email);

        if (! $user || ! password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            $this->auditLog->logFromRequest($request, null, 'admin.login.failed', 'user', null, ['email' => $email]);
            $this->session->set('_login_error', 'Invalid email or password.');
            $this->session->set('_old_input', ['email' => $email]);

            return Response::redirect('/admin/login');
        }

        if (($user['status'] ?? '') !== 'active') {
            $this->auditLog->logFromRequest($request, (int) $user['id'], 'admin.login.inactive', 'user', (int) $user['id']);
            $this->session->set('_login_error', 'Your account is inactive. Please contact a system administrator.');
            $this->session->set('_old_input', ['email' => $email]);

            return Response::redirect('/admin/login');
        }

        // Transparent rehash if the stored hash used a weaker/older cost factor.
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_BCRYPT, ['cost' => 12])) {
            $this->userRepo->updatePasswordHash((int) $user['id'], password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]));
        }

        // Regenerate session ID to prevent session fixation.
        $this->session->regenerate();

        $this->session->set('admin_user_id', (int) $user['id']);
        $this->session->set('admin_role', $user['role']);
        $this->session->set('admin_name', $user['name']);

        $this->userRepo->updateLastLogin((int) $user['id']);

        $this->auditLog->logFromRequest($request, (int) $user['id'], 'admin.login.success', 'user', (int) $user['id']);

        return Response::redirect($this->dashboardFor((string) $user['role']));
    }

    /**
     * Resolve the post-login landing route for a given role.
     * All admin roles share the role-aware dashboard; this keeps redirection
     * centralised and easy to extend if dedicated dashboards are added later.
     */
    private function dashboardFor(string $role): string
    {
        return match ($role) {
            'super_admin', 'event_manager', 'checkin_staff' => '/admin/dashboard',
            default => '/admin/dashboard',
        };
    }

    /** POST /admin/logout */
    public function logout(Request $request): Response
    {
        $userId = $this->session->get('admin_user_id');

        if ($userId) {
            $this->auditLog->logFromRequest($request, (int) $userId, 'admin.logout');
        }

        $this->session->destroy();

        return Response::redirect('/admin/login');
    }
}
