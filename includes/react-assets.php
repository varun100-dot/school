<?php
// Zuvio Global School - Vite Manifest Asset Loader for React Islands
// Loads compiled production assets from /assets/react/ without requiring Vite dev server.

if (!function_exists('render_react_island_assets')) {
    function render_react_island_assets($entry = 'resources/react/app.jsx') {
        if (defined('ZUVIO_REACT_ASSETS_RENDERED')) {
            return;
        }
        define('ZUVIO_REACT_ASSETS_RENDERED', true);

        $root = dirname(__FILE__) . '/..';
        $manifest_path = $root . '/assets/react/.vite/manifest.json';
        if (!file_exists($manifest_path)) {
            $manifest_path = $root . '/assets/react/manifest.json';
        }
        if (!file_exists($manifest_path)) {
            error_log('[React Islands] Vite manifest not found. Run `npm run build`.');
            return;
        }

        $manifest = json_decode(file_get_contents($manifest_path), true);
        if (!is_array($manifest) || !isset($manifest[$entry])) {
            return;
        }

        $chunk = $manifest[$entry];

        // Emit any CSS chunks first
        if (!empty($chunk['css']) && is_array($chunk['css'])) {
            foreach ($chunk['css'] as $css_file) {
                echo '<link rel="stylesheet" href="/assets/react/' . htmlspecialchars($css_file, ENT_QUOTES, 'UTF-8') . '">' . "\n";
            }
        }

        // Emit module JS entry
        if (!empty($chunk['file'])) {
            echo '<script type="module" src="/assets/react/' . htmlspecialchars($chunk['file'], ENT_QUOTES, 'UTF-8') . '"></script>' . "\n";
        }
    }
}
