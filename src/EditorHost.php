<?php

namespace Sleak\Gutenberg;

use Illuminate\Support\Facades\Vite;

class EditorHost
{
    public const EDITOR_SETTINGS_PRIORITY = 30;

    public function boot(): void
    {
        if (! function_exists('add_action')) {
            return;
        }

        add_action('init', [app(BlockRegistry::class), 'register']);
        add_filter('block_editor_settings_all', [$this, 'blockEditorSettings'], self::EDITOR_SETTINGS_PRIORITY);
        add_action('admin_head', [$this, 'adminHead']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueueScripts'], 25);
        add_filter('block_categories_all', [app(BlockCategory::class), 'register']);
        add_filter('allowed_block_types_all', [app(AllowedBlocks::class), 'filter'], 10, 2);

        app(FilterAutoloader::class)->boot();
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public function blockEditorSettings(array $settings): array
    {
        if (! class_exists(Vite::class)) {
            return $settings;
        }

        $style = Vite::asset((string) config('gutenberg.editor.style'));
        $overrides = Vite::asset((string) config('gutenberg.editor.overrides'));

        $settings['styles'][] = ['css' => "@import url('{$style}')"];
        $settings['styles'][] = ['css' => "@import url('{$overrides}')"];

        $iframeConfig = function_exists('wp_json_encode')
            ? wp_json_encode($this->payload(true))
            : json_encode($this->payload(true));

        $inlineScript = sprintf('<script>window.sleak=%s;</script>', $iframeConfig);
        $iframeScript = Vite::asset((string) config('gutenberg.editor.iframe_script'));
        $moduleScript = sprintf('<script type="module" src="%s"></script>', esc_url($iframeScript));

        if (isset($settings['__unstableResolvedAssets']['scripts'])) {
            $settings['__unstableResolvedAssets']['scripts'] .= $inlineScript.$moduleScript;
        }

        return $settings;
    }

    public function adminHead(): void
    {
        if (! function_exists('get_current_screen') || ! get_current_screen()?->is_block_editor()) {
            return;
        }

        if (! class_exists(Vite::class) || Vite::isRunningHot()) {
            return;
        }

        $dependencies = json_decode((string) Vite::content((string) config('gutenberg.editor.deps')));

        if (! is_array($dependencies)) {
            return;
        }

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }
    }

    public function enqueueScripts(): void
    {
        $handle = (string) config('gutenberg.editor.handle', 'editor-js');
        $dependencies = config('gutenberg.editor.dependencies', ['wp-i18n', 'parity']);

        wp_enqueue_script(
            $handle,
            Vite::asset((string) config('gutenberg.editor.script')),
            is_array($dependencies) ? $dependencies : ['wp-i18n', 'parity'],
            null,
            true
        );

        wp_localize_script($handle, 'sleak', $this->payload(false));

        $translations = config('gutenberg.editor.translations');

        if (is_string($translations) && $translations !== '') {
            wp_set_script_translations($handle, (string) config('gutenberg.text_domain', 'sleak'), $translations);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(bool $withIconSvg): array
    {
        if (! function_exists('apply_filters')) {
            return [];
        }

        $payload = apply_filters('sleak/editor/config', [], $withIconSvg);

        return is_array($payload) ? $payload : [];
    }
}
