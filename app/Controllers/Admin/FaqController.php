<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\FaqRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class FaqController
{
    public function __construct(
        private readonly View             $view,
        private readonly Session          $session,
        private readonly FaqRepository    $repo,
        private readonly AuditLogService  $auditLog,
    ) {
    }

    public function index(Request $request): Response
    {
        return Response::html($this->view->render('admin/faqs/index', [
            'pageTitle' => 'FAQs | Admin',
            'faqs'      => $this->repo->all(),
            'adminRole' => $this->session->get('admin_role'),
            'success'   => $this->session->flash('_success'),
        ], 'layouts/admin'));
    }

    public function store(Request $request): Response
    {
        $id = $this->repo->create([
            'question'   => trim($request->input('question', '')),
            'answer'     => trim($request->input('answer', '')),
            'is_active'  => 1,
            'sort_order' => (int) $request->input('sort_order', 0),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'faq.created', 'faq', $id);
        $this->session->set('_success', 'FAQ created.');

        return Response::redirect('/admin/faqs');
    }

    public function update(Request $request, string $id): Response
    {
        $this->repo->update((int) $id, [
            'question'   => trim($request->input('question', '')),
            'answer'     => trim($request->input('answer', '')),
            'is_active'  => (int) (bool) $request->input('is_active', 1),
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'faq.updated', 'faq', (int) $id);
        $this->session->set('_success', 'FAQ updated.');

        return Response::redirect('/admin/faqs');
    }
}
