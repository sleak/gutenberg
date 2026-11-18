<?php

use Sleak\Gutenberg\Tests\TestCase;

uses(TestCase::class)->in('Unit');

if (! function_exists('apply_filters')) {
    function apply_filters(string $hook, mixed $value, mixed ...$args): mixed
    {
        return $value;
    }
}

if (! function_exists('register_block_type')) {
    function register_block_type(string $path): void
    {
        $GLOBALS['sleak_registered_blocks'][] = $path;
    }
}

if (! function_exists('add_action')) {
    function add_action(string $hook, mixed $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        $GLOBALS['sleak_hooks'][] = [$hook, $priority];
    }
}

if (! function_exists('add_filter')) {
    function add_filter(string $hook, mixed $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        $GLOBALS['sleak_hooks'][] = [$hook, $priority];
    }
}
