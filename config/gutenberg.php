<?php

return [
    'blocks_path' => function_exists('resource_path') ? resource_path('js/gutenberg/blocks') : null,
    'filters_path' => function_exists('app_path') ? app_path('Blocks/Filters') : null,
    'category' => [
        'slug' => 'sleak',
        'title' => 'sleak',
    ],
    'allowed' => null,
    'text_domain' => 'sleak',
    'editor' => [
        'style' => 'resources/css/editor.css',
        'overrides' => 'resources/css/editor-overrides.scss',
        'script' => 'resources/js/editor.js',
        'iframe_script' => 'resources/js/editor-iframe.js',
        'deps' => 'editor.deps.json',
        'handle' => 'editor-js',
        'dependencies' => ['wp-i18n', 'parity'],
        'translations' => null,
    ],
];
