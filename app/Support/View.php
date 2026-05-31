<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use RuntimeException;

final class View
{
    public function __construct(private readonly string $viewPath)
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $view, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $content = $this->renderFile($this->path($view), $data);

        if ($layout === null) {
            return $content;
        }

        return $this->renderFile($this->path($layout), array_merge($data, [
            'content' => $content,
        ]));
    }

    /**
     * @param array<string, mixed> $data
     */
    private function renderFile(string $path, array $data): string
    {
        if (! is_file($path)) {
            throw new RuntimeException(sprintf('View [%s] was not found.', $path));
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $path;

        return (string) ob_get_clean();
    }

    private function path(string $view): string
    {
        // Support both dot-notation (pages.home) and slash-notation (pages/home)
        $normalized = str_replace(['.', '/'], DIRECTORY_SEPARATOR, $view);

        return $this->viewPath . DIRECTORY_SEPARATOR . $normalized . '.php';
    }
}
