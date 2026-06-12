<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\SelfieFrameSettingsRepository;
use FaithFitness\Repositories\SelfieFrameTemplateRepository;
use FaithFitness\Support\Logger;

final class SelfieFrameTemplateService
{
    private const UPLOAD_DIR     = 'assets/selfie-frames/templates';
    private const MAX_FILE_BYTES = 5 * 1024 * 1024; // 5 MB

    public function __construct(
        private readonly SelfieFrameTemplateRepository $templateRepo,
        private readonly SelfieFrameSettingsRepository $settingsRepo,
        private readonly Logger                        $logger,
    ) {
    }

    /**
     * Validate, store, and register an uploaded frame overlay PNG.
     *
     * @param  array<string, mixed> $file   $_FILES['overlay'] element
     * @param  string               $name   Admin-given template name
     * @param  int                  $adminId
     * @return array{success:bool, message:string, id:int|null}
     */
    public function uploadTemplate(array $file, string $name, int $adminId): array
    {
        // Validate upload presence
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'No file uploaded or upload failed.', 'id' => null];
        }

        // File size
        if (($file['size'] ?? 0) > self::MAX_FILE_BYTES) {
            return ['success' => false, 'message' => 'Frame overlay exceeds the allowed 5 MB file size.', 'id' => null];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');

        if (! is_uploaded_file($tmpPath)) {
            return ['success' => false, 'message' => 'Invalid upload source.', 'id' => null];
        }

        // MIME type — must be image/png
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($tmpPath);

        if ($mime !== 'image/png') {
            return ['success' => false, 'message' => 'Frame overlay must be a PNG file.', 'id' => null];
        }

        // Dimensions — exactly 1080×1080
        $info = @getimagesize($tmpPath);
        if (! $info || $info[0] !== 1080 || $info[1] !== 1080) {
            return ['success' => false, 'message' => 'Frame overlay must be exactly 1080×1080 pixels.', 'id' => null];
        }

        // Store in the public assets folder so the canvas can load them same-origin
        $uploadBase = public_path(self::UPLOAD_DIR);
        if (! is_dir($uploadBase)) {
            mkdir($uploadBase, 0755, true);
        }

        $filename = bin2hex(random_bytes(16)) . '.png';
        $dest     = $uploadBase . DIRECTORY_SEPARATOR . $filename;

        if (! move_uploaded_file($tmpPath, $dest)) {
            $this->logger->error('SelfieFrame: failed to move uploaded overlay', ['dest' => $dest]);
            return ['success' => false, 'message' => 'Unable to save frame overlay. Please try again.', 'id' => null];
        }

        $photoAreaJson  = json_encode(['x' => 0, 'y' => 0, 'width' => 1080, 'height' => 1080]);
        $textLayoutJson = json_encode($this->defaultTextLayout());

        $id = $this->templateRepo->create([
            'name'             => $name,
            'overlay_path'     => $filename,
            'preview_path'     => null,
            'canvas_width'     => 1080,
            'canvas_height'    => 1080,
            'photo_area_json'  => $photoAreaJson,
            'text_layout_json' => $textLayoutJson,
            'is_active'        => 0,
            'created_by'       => $adminId,
        ]);

        return ['success' => true, 'message' => 'Frame template uploaded successfully.', 'id' => $id];
    }

    public function activateTemplate(int $id): bool
    {
        $template = $this->templateRepo->findById($id);
        if (! $template) {
            return false;
        }

        $this->templateRepo->activate($id);
        $this->settingsRepo->setActiveTemplate($id);
        return true;
    }

    public function deleteTemplate(int $id): bool
    {
        $template = $this->templateRepo->findById($id);
        if (! $template) {
            return false;
        }

        // Remove file from public assets
        $filePath = public_path(self::UPLOAD_DIR . '/' . basename((string) ($template['overlay_path'] ?? '')));
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        // If this was the active template, clear the settings reference
        $settings = $this->settingsRepo->first();
        if ($settings && (int) ($settings['active_template_id'] ?? 0) === $id) {
            $this->settingsRepo->setActiveTemplate(null);
        }

        $this->templateRepo->delete($id);
        return true;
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
