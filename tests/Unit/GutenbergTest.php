<?php

use Sleak\Gutenberg\AllowedBlocks;
use Sleak\Gutenberg\BlockCategory;
use Sleak\Gutenberg\BlockRegistry;
use Sleak\Gutenberg\EditorHost;
use Sleak\Gutenberg\FilterAutoloader;

test('registry registers each block.json', function () {
    $GLOBALS['sleak_registered_blocks'] = [];
    $dir = sys_get_temp_dir().'/sleak-blocks-'.uniqid();
    mkdir($dir.'/notice', 0777, true);
    file_put_contents($dir.'/notice/block.json', '{}');
    config(['gutenberg.blocks_path' => $dir]);

    app(BlockRegistry::class)->register();

    expect($GLOBALS['sleak_registered_blocks'])->toBe([$dir.'/notice/block.json']);
});

test('category appends the configured slug', function () {
    config(['gutenberg.category.slug' => 'sleak', 'gutenberg.category.title' => 'Sleak']);

    $categories = app(BlockCategory::class)->register([]);

    expect($categories[0]['slug'])->toBe('sleak')
        ->and($categories[0]['title'])->toBe('Sleak');
});

test('allowlist returns wordpress when config is null', function () {
    config(['gutenberg.allowed' => null]);

    expect(app(AllowedBlocks::class)->filter(true))->toBeTrue();
});

test('allowlist returns the configured list', function () {
    config(['gutenberg.allowed' => ['sleak/card']]);

    expect(app(AllowedBlocks::class)->filter(true))->toBe(['sleak/card']);
});

test('editor host injects after parity', function () {
    expect(EditorHost::EDITOR_SETTINGS_PRIORITY)->toBe(30)
        ->and(app(EditorHost::class)->payload(true))->toBe([]);
});

test('filter class names follow the theme path', function () {
    $name = app(FilterAutoloader::class)->className(
        '/theme/app/Blocks/Filters/CoreImage.php',
        '/theme/app',
        'App\\'
    );

    expect($name)->toBe('App\\Blocks\\Filters\\CoreImage');
});

test('make:block writes a basic block', function () {
    $destination = resource_path('js/gutenberg/blocks/notice');

    if (is_dir($destination)) {
        array_map('unlink', glob($destination.'/*') ?: []);
        rmdir($destination);
    }

    $this->artisan('make:block', ['name' => 'sleak/notice', '--template' => 'basic'])
        ->assertSuccessful();

    $json = json_decode((string) file_get_contents($destination.'/block.json'), true);

    expect($json['name'])->toBe('sleak/notice')
        ->and($json['apiVersion'])->toBe(3)
        ->and(is_file($destination.'/render.php'))->toBeTrue();

    array_map('unlink', glob($destination.'/*') ?: []);
    rmdir($destination);
});
