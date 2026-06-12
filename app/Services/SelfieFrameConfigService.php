<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\SelfieFrameCampaignTextRepository;
use FaithFitness\Repositories\SelfieFrameSettingsRepository;
use FaithFitness\Repositories\SelfieFrameTemplateRepository;

final class SelfieFrameConfigService
{
    public function __construct(
        private readonly SelfieFrameSettingsRepository     $settingsRepo,
        private readonly SelfieFrameTemplateRepository     $templateRepo,
        private readonly SelfieFrameCampaignTextRepository $campaignTextRepo,
    ) {
    }

    /** @return array<string, mixed> */
    public function buildPublicConfig(): array
    {
        $settings = $this->settingsRepo->first();

        if (! $settings) {
            return ['enabled' => false];
        }

        $activeTemplate = $this->resolveActiveTemplate($settings);
        $campaignTexts  = $this->campaignTextRepo->allActive();

        return [
            'enabled' => (bool) ($settings['is_enabled'] ?? false),
            'canvas'  => ['width' => 1080, 'height' => 1080],
            'active_template'  => $activeTemplate,
            'event' => [
                'date'        => $settings['event_date'] ?? '',
                'venue'       => $settings['event_venue'] ?? '',
                'website_url' => $settings['website_url'] ?? '',
            ],
            'allow_text_selection' => (bool) ($settings['allow_text_selection'] ?? true),
            'default_campaign_text' => $settings['default_campaign_text'] ?? '',
            'campaign_texts' => array_column($campaignTexts, 'text'),
        ];
    }

    /** @param array<string, mixed> $settings
     *  @return array<string, mixed>|null */
    private function resolveActiveTemplate(array $settings): ?array
    {
        $template = null;

        if (! empty($settings['active_template_id'])) {
            $template = $this->templateRepo->findById((int) $settings['active_template_id']);
        }

        if (! $template) {
            $template = $this->templateRepo->findActive();
        }

        if (! $template) {
            return null;
        }

        $photoArea  = $this->decodeJson($template['photo_area_json'] ?? null, [
            'x' => 0, 'y' => 0, 'width' => 1080, 'height' => 1080,
        ]);
        $textLayout = $this->decodeJson($template['text_layout_json'] ?? null, $this->defaultTextLayout());

        return [
            'id'          => (int) $template['id'],
            'name'        => $template['name'],
            'overlay_url' => '/assets/selfie-frames/templates/' . basename((string) ($template['overlay_path'] ?? '')),
            'photo_area'  => $photoArea,
            'text_layout' => $textLayout,
        ];
    }

    private function decodeJson(?string $json, array $fallback): array
    {
        if (! $json) {
            return $fallback;
        }
        $decoded = json_decode($json, true);
        return \is_array($decoded) ? $decoded : $fallback;
    }

    private function defaultTextLayout(): array
    {
        return [
            'campaign_text' => [
                'x' => 540, 'y' => 820, 'max_width' => 850,
                'font_size' => 54, 'font_weight' => '700',
                'align' => 'center', 'color' => '#ffffff',
            ],
            'event_date' => [
                'x' => 540, 'y' => 900,
                'font_size' => 30, 'font_weight' => '600',
                'align' => 'center', 'color' => '#ffffff',
            ],
            'venue' => [
                'x' => 540, 'y' => 945,
                'font_size' => 24, 'font_weight' => '500',
                'align' => 'center', 'color' => '#ffffff',
            ],
            'website_url' => [
                'x' => 540, 'y' => 1000,
                'font_size' => 24, 'font_weight' => '500',
                'align' => 'center', 'color' => '#ffffff',
            ],
        ];
    }
}
