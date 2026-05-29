<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Support\Config;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\View;

final class HomeController
{
    public function __construct(
        private readonly View $view,
        private readonly Config $config
    ) {
    }

    public function index(Request $request): Response
    {
        return Response::html($this->view->render('pages.home', [
            'title' => 'Faith & Fitness Rally Lagos | Fitness, Faith, Wellness & Community Event',
            'description' => 'Register for Faith & Fitness Rally Lagos, a community event combining fitness activities, faith, inspiration, networking, wellness, and personal growth.',
            'appName' => $this->config->get('app.name'),
            'appUrl' => $this->config->get('app.url'),
        ]));
    }

    public function health(Request $request): Response
    {
        return Response::json([
            'success' => true,
            'message' => 'Faith & Fitness Rally Lagos is ready.',
            'data' => [
                'environment' => $this->config->get('app.env'),
                'debug' => $this->config->get('app.debug'),
            ],
        ]);
    }
}
