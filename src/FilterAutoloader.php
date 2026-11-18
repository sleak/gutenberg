<?php

namespace Sleak\Gutenberg;

use ReflectionClass;
use Symfony\Component\Finder\Finder;

class FilterAutoloader
{
    public function boot(): void
    {
        $filtersPath = config('gutenberg.filters_path');

        if (! is_string($filtersPath) || ! is_dir($filtersPath) || ! function_exists('app')) {
            return;
        }

        $namespace = app()->getNamespace();
        $finder = (new Finder)->files()->in($filtersPath)->name('*.php');

        foreach ($finder as $file) {
            $className = $this->className($file->getPathname(), app_path(), $namespace);

            if (! class_exists($className)) {
                continue;
            }

            $reflection = new ReflectionClass($className);

            if (! $reflection->isInstantiable()) {
                continue;
            }

            app()->make($className);
        }
    }

    public function className(string $pathname, string $appPath, string $namespace): string
    {
        return $namespace.trim(str_replace(
            [$appPath, DIRECTORY_SEPARATOR, '.php'],
            ['', '\\', ''],
            $pathname
        ), '\\');
    }
}
