<?php

if (! function_exists('apply_filters')) {
    function apply_filters(string $hook, mixed $value, mixed ...$args): mixed
    {
        return $value;
    }
}

if (! function_exists('register_block_type')) {
    function register_block_type(string $path): void {}
}

if (! function_exists('add_action')) {
    function add_action(string $hook, mixed $callback, int $priority = 10, int $acceptedArgs = 1): void {}
}

if (! function_exists('add_filter')) {
    function add_filter(string $hook, mixed $callback, int $priority = 10, int $acceptedArgs = 1): void {}
}

if (! function_exists('esc_url')) {
    function esc_url(string $url): string
    {
        return $url;
    }
}

if (! function_exists('wp_json_encode')) {
    function wp_json_encode(mixed $value): string|false
    {
        return json_encode($value);
    }
}

if (! function_exists('wp_enqueue_script')) {
    function wp_enqueue_script(string $handle, string $src = '', array $deps = [], mixed $ver = false, bool|array $args = false): void {}
}

if (! function_exists('wp_localize_script')) {
    function wp_localize_script(string $handle, string $object, array $data): bool
    {
        return true;
    }
}

if (! function_exists('wp_set_script_translations')) {
    function wp_set_script_translations(string $handle, string $domain = 'default', ?string $path = null): bool
    {
        return true;
    }
}

if (! function_exists('wp_script_is')) {
    function wp_script_is(string $handle): bool
    {
        return false;
    }
}

if (! function_exists('get_current_screen')) {
    function get_current_screen(): mixed
    {
        return null;
    }
}

if (! function_exists('translate')) {
    function translate(string $text, string $domain = 'default'): string
    {
        return $text;
    }
}
