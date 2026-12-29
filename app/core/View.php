<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Minimal template renderer with optional layout support.
 */
final class View
{
    /**
     * Render a view template, optionally wrapped in a layout.
     *
     * @param string      $template Path relative to app/views, without ".php".
     * @param array       $data     Variables made available to the template.
     * @param string|null $layout   Layout path or null for no layout.
     */
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/app'): string
    {
        // Error pages are rendered as self-contained documents.
        if (str_starts_with($template, 'errors/')) {
            $layout = null;
        }

        $content = self::partial($template, $data);

        if ($layout === null) {
            return $content;
        }

        return self::partial($layout, array_merge($data, ['content' => $content]));
    }

    private static function partial(string $template, array $data): string
    {
        $file = BASE_PATH . '/app/views/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
