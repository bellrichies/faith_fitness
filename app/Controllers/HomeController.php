<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Repositories\FaqRepository;
use FaithFitness\Repositories\MediaItemRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Support\Config;
use FaithFitness\Support\Database;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\View;

final class HomeController
{
    public function __construct(
        private readonly View     $view,
        private readonly Config   $config,
        private readonly Database $db,
    ) {
    }

    public function index(Request $request): Response
    {
        $eventSettings = $this->resolveEventSettings();

        if (($eventSettings['sales_status'] ?? 'open') === 'pre_launch') {
            return Response::redirect('/pre-launch');
        }

        $schema = $this->buildEventSchema($eventSettings);

        return Response::html(
            $this->view->render('pages/home', [
                'pageTitle'             => 'Faith & Fitness Rally Lagos | Fitness, Faith, Wellness & Community Event',
                'metaDescription'       => 'Register for Faith & Fitness Rally Lagos, a powerful event combining fitness activities, faith, inspiration, networking, wellness, and community growth.',
                'canonicalUrl'          => url('/'),
                'eventSchema'           => $schema,
                'eventDate'             => ! empty($eventSettings['event_date']) ? date('l, F j, Y', strtotime($eventSettings['event_date'])) : null,
                'eventTime'             => ! empty($eventSettings['event_time']) ? date('g:i A', strtotime($eventSettings['event_time'])) : null,
                'eventVenue'            => $eventSettings['venue'] ?? null,
                'ticketPackages'        => $this->resolveTicketPackages(),
                'mediaItems'            => $this->resolveMediaItems(),
                'faqs'                  => $this->resolveFaqs(),
                'testimonials'          => $this->resolveTestimonials(),
                'salesStatus'           => $eventSettings['sales_status'] ?? 'open',
                'contactPhone'          => $this->config->get('app.contact.phone'),
                'contactEmail'          => $this->config->get('app.contact.email'),
                'whatsappSupportNumber' => $this->config->get('app.contact.whatsapp_support_number'),
            ], 'layouts/public')
        );
    }

    public function health(Request $request): Response
    {
        return Response::json([
            'success'     => true,
            'message'     => 'Faith & Fitness Rally Lagos is operational.',
            'environment' => $this->config->get('app.env', 'unknown'),
            'debug'       => $this->config->get('app.debug', false),
            'timestamp'   => date('c'),
        ]);
    }

    private function resolveEventSettings(): array
    {
        try {
            return (new EventSettingsRepository($this->db))->first() ?? [];
        } catch (\Throwable) {
            return [];
        }
    }

    private function resolveTicketPackages(): array
    {
        try {
            return (new TicketPackageRepository($this->db))->allActive();
        } catch (\Throwable) {
            return [];
        }
    }

    private function resolveMediaItems(): array
    {
        try {
            return (new MediaItemRepository($this->db))->allActive();
        } catch (\Throwable) {
            return [];
        }
    }

    private function resolveFaqs(): array
    {
        try {
            return (new FaqRepository($this->db))->allActive();
        } catch (\Throwable) {
            return [];
        }
    }

    private function resolveTestimonials(): array
    {
        try {
            return $this->db->select('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
        } catch (\Throwable) {
            return [];
        }
    }

    private function buildEventSchema(array $settings): string
    {
        $schema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Event',
            'name'        => $settings['event_name'] ?? 'Faith & Fitness Rally Lagos',
            'description' => $settings['description'] ?? 'A community event combining fitness, faith, inspiration, networking, and wellness.',
            'image'       => url('assets/faith-fitness-hero.png'),
            'url'         => url('/'),
            'organizer'   => ['@type' => 'Organization', 'name' => 'Faith & Fitness Rally Lagos'],
            'location'    => [
                '@type'   => 'Place',
                'name'    => $settings['venue'] ?? 'Lagos, Nigeria',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Lagos', 'addressCountry' => 'NG'],
            ],
            'offers' => [
                ['@type' => 'Offer', 'name' => 'Regular Pass', 'price' => '3500', 'priceCurrency' => 'NGN', 'availability' => 'https://schema.org/InStock', 'url' => url('/register')],
                ['@type' => 'Offer', 'name' => 'Premium Pass', 'price' => '9500', 'priceCurrency' => 'NGN', 'availability' => 'https://schema.org/InStock', 'url' => url('/register')],
            ],
        ];

        if (! empty($settings['event_date'])) {
            $schema['startDate'] = ! empty($settings['event_time'])
                ? $settings['event_date'] . 'T' . $settings['event_time']
                : $settings['event_date'];
        }

        return (string) json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
