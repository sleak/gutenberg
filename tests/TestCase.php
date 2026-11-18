<?php

namespace Sleak\Gutenberg\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Sleak\Gutenberg\GutenbergServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            GutenbergServiceProvider::class,
        ];
    }
}
