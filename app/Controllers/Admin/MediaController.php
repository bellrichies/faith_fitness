<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\MediaItemRepository;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class MediaController
{
    public function __construct(
        private readonly View                $view,
        private readonly Session             $session,
        private readonly MediaItemRepository $repo,
        private readonly AuditLogService     $auditLog,
    ) {
    }

    public function index(Request $request): Response
    {
        return Response::html($this->view->render('admin/media/index', [
            'pageTitle'  => 'Media Items | Admin',
            'mediaItems' => $this->repo->all(),
            'adminRole'  => $this->session->get('admin_role'),
            'success'    => $this->session->flash('_success'),
        ], 'layouts/admin'));
    }

    public function store(Request $request): Response
    {
        $id = $this->repo->create([
            'title'       => trim($request->input('title', '')),
            'description' => trim($request->input('description', '')),
            'media_type'  => $request->input('media_type', 'video'),
            'url'         => trim($request->input('url', '')),
            'embed_code'  => trim($request->input('embed_code', '')),
            'category'    => trim($request->input('category', '')),
            'is_active'   => (int) (bool) $request->input('is_active', 1),
            'sort_order'  => (int) $request->input('sort_order', 0),
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'media_item.created', 'media_item', $id);
        $this->session->set('_success', 'Media item created.');

        return Response::redirect('/admin/media');
    }

    public function update(Request $request, string $id): Response
    {
        $this->repo->update((int) $id, [
            'title'       => trim($request->input('title', '')),
            'description' => trim($request->input('description', '')),
            'media_type'  => $request->input('media_type', 'video'),
            'url'         => trim($request->input('url', '')),
            'embed_code'  => trim($request->input('embed_code', '')),
            'category'    => trim($request->input('category', '')),
            'is_active'   => (int) (bool) $request->input('is_active', 1),
            'sort_order'  => (int) $request->input('sort_order', 0),
        ]);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'media_item.updated', 'media_item', (int) $id);
        $this->session->set('_success', 'Media item updated.');

        return Response::redirect('/admin/media');
    }

    public function delete(Request $request, string $id): Response
    {
        $this->repo->delete((int) $id);
        $this->auditLog->logFromRequest($request, $this->session->get('admin_user_id'), 'media_item.deleted', 'media_item', (int) $id);
        $this->session->set('_success', 'Media item deleted.');

        return Response::redirect('/admin/media');
    }
}
