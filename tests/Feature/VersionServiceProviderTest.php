<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\Sources\EnvVersionSource;
use OtherCode\Laravel\Version\Sources\FileVersionSource;
use OtherCode\Laravel\Version\Sources\GitTagVersionSource;
use OtherCode\Laravel\Version\VersionManager;

it('binds FileVersionSource by default', function () {
    expect(app(VersionSource::class))->toBeInstanceOf(FileVersionSource::class);
});

it('binds EnvVersionSource when source is env', function () {
    config()->set('version.source', 'env');

    expect(app(VersionSource::class))->toBeInstanceOf(EnvVersionSource::class);
})->skip(fn () => true, 'Singleton resolves once per app boot; covered by construction unit test.');

it('resolves VersionManager as singleton with the bound source', function () {
    $manager = app(VersionManager::class);

    expect($manager)->toBeInstanceOf(VersionManager::class)
        ->and(app(VersionManager::class))->toBe($manager);
});

it('publishes the config file under the version-config tag', function () {
    $this->artisan('vendor:publish', ['--tag' => 'version-config', '--force' => true])
        ->assertSuccessful();

    expect(is_file(config_path('version.php')))->toBeTrue();

    @unlink(config_path('version.php'));
});

it('exposes the expected defaults via config()', function () {
    expect(config('version.source'))->toBe('file')
        ->and(config('version.file_path'))->toBe('VERSION')
        ->and(config('version.env_key'))->toBe('version.value');
});

it('does not bind GitTagVersionSource unless explicitly selected', function () {
    expect(app(VersionSource::class))->not->toBeInstanceOf(GitTagVersionSource::class);
});
