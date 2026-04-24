<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Sources\EnvVersionSource;
use OtherCode\Laravel\Version\Tests\TestCase;

uses(TestCase::class);

it('reads the version from the configured config key', function () {
    config()->set('version.value', 'v3.4.5-rc1');

    $version = (new EnvVersionSource)->version();

    expect($version->major)->toBe('3')
        ->and($version->minor)->toBe('4')
        ->and($version->patch)->toBe('5')
        ->and($version->status)->toBe('rc1');
});

it('falls back to v0.0.0-dev when the configured key is empty', function () {
    config()->set('version.value', '');

    $version = (new EnvVersionSource)->version();

    expect((string) $version)->toBe('0.0.0-dev');
});

it('honours a custom config key', function () {
    config()->set('custom.release', '9.9.9');

    $version = (new EnvVersionSource('custom.release'))->version();

    expect((string) $version)->toBe('9.9.9');
});
