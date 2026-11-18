<?php

namespace Sleak\Gutenberg\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class BlockMakeCommand extends Command
{
    protected $signature = 'make:block {name : Block name, with or without the sleak/ prefix}
                            {--template=basic : basic, innerblocks, or dynamic}
                            {--force : Overwrite existing files}';

    protected $description = 'Create a native Gutenberg block';

    public function handle(): int
    {
        $name = $this->blockName((string) $this->argument('name'));
        $template = (string) $this->option('template');
        $stubDir = $this->stubDirectory($template);

        if (! is_dir($stubDir)) {
            $this->components->error("Unknown template [{$template}].");

            return self::FAILURE;
        }

        $destination = resource_path('js/gutenberg/blocks/'.$name);

        if (is_dir($destination) && ! $this->option('force')) {
            $this->components->error("Block already exists at {$destination}.");

            return self::FAILURE;
        }

        if (! is_dir($destination) && ! mkdir($destination, 0755, true) && ! is_dir($destination)) {
            $this->components->error("Could not create {$destination}.");

            return self::FAILURE;
        }

        $title = Str::headline($name);
        $replacements = [
            'DummyBlockName' => 'sleak/'.$name,
            'DummyBlockTitle' => $title,
            'DummyCategory' => (string) config('gutenberg.category.slug', 'sleak'),
            'DummyTextDomain' => (string) config('gutenberg.text_domain', 'sleak'),
        ];

        foreach (scandir($stubDir) ?: [] as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $contents = (string) file_get_contents($stubDir.'/'.$file);
            file_put_contents($destination.'/'.$file, strtr($contents, $replacements));
        }

        $this->components->info("Block [sleak/{$name}] created at resources/js/gutenberg/blocks/{$name}.");

        return self::SUCCESS;
    }

    protected function blockName(string $name): string
    {
        $name = trim($name, '/');

        if (str_contains($name, '/')) {
            $name = Str::after($name, '/');
        }

        return Str::kebab($name);
    }

    protected function stubDirectory(string $template): string
    {
        return dirname(__DIR__, 2).'/stubs/block/'.$template;
    }
}
