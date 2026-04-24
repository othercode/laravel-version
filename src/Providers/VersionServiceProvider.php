<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Providers;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\Sources\ConfigVersionSource;
use OtherCode\Laravel\Version\Sources\EnvVersionSource;
use OtherCode\Laravel\Version\Sources\FileVersionSource;
use OtherCode\Laravel\Version\Sources\GitTagVersionSource;
use OtherCode\Laravel\Version\VersionManager;

/**
 * Class VersionServiceProvider
 *
 * Registers the selected {@see VersionSource} adapter and the
 * {@see VersionManager} facade as singletons. The adapter is chosen
 * via `config('version.source')`, which defaults to `file`.
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
final class VersionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/version.php', 'version');

        $this->app->singleton(VersionSource::class, function (Application $app): VersionSource {
            $config = $app->make(Repository::class);
            $source = (string) $config->get('version.source', 'file');

            return match ($source) {
                'env' => new EnvVersionSource((string) $config->get('version.env_key', 'version.value')),
                'git' => new GitTagVersionSource,
                'config' => new ConfigVersionSource((string) $config->get('version.config_prefix', 'version')),
                default => new FileVersionSource((string) $config->get('version.file_path', 'VERSION')),
            };
        });

        $this->app->singleton(VersionManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../config/version.php' => config_path('version.php'),
            ], 'version-config');
        }
    }
}
