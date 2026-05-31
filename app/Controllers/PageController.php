<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Support\Config;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\View;

final class PageController
{
    public function __construct(
        private readonly View   $view,
        private readonly Config $config,
    ) {
    }

    /** GET /privacy-policy */
    public function privacyPolicy(Request $request): Response
    {
        return Response::html($this->view->render('pages/privacy-policy', [
            'pageTitle'             => 'Privacy Policy | Faith & Fitness Rally Lagos',
            'metaDescription'       => 'Read the Privacy Policy for Faith & Fitness Rally Lagos.',
            'canonicalUrl'          => url('/privacy-policy'),
            'privacyVersion'        => $this->config->get('app.privacy.version', '1.0'),
            'contactPhone'          => $this->config->get('app.contact.phone'),
            'contactEmail'          => $this->config->get('app.contact.email'),
            'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
        ], 'layouts/public'));
    }
}
