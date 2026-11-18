<?php

namespace Sleak\Gutenberg;

use Illuminate\Support\ServiceProvider;
use Sleak\Gutenberg\Console\BlockMakeCommand;

class GutenbergServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__).'/config/gutenberg.php', 'gutenberg');

        $this->app->singleton(BlockRegistry::class);
        $this->app->singleton(BlockCategory::class);
        $this->app->singleton(AllowedBlocks::class);
        $this->app->singleton(FilterAutoloader::class);
        $this->app->singleton(EditorHost::class);
    }

    public function boot(): void
    {
        $this->app->make(EditorHost::class)->boot();

        if ($this->app->runningInConsole()) {
            $this->commands([
                BlockMakeCommand::class,
            ]);

            $this->publishes([
                dirname(__DIR__).'/config/gutenberg.php' => config_path('gutenberg.php'),
            ], 'sleak-gutenberg-config');
        }
    }
}
