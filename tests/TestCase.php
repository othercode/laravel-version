<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use OtherCode\Laravel\Version\Providers\VersionServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            VersionServiceProvider::class,
        ];
    }
}
