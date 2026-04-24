<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Sources\ConfigVersionSource;
use OtherCode\Laravel\Version\Tests\TestCase;

uses(TestCase::class);

it('reads major/minor/patch/status from the configured prefix', function () {
    config()->set('version.major', '3');
    config()->set('version.minor', '4');
    config()->set('version.patch', '5');
    config()->set('version.status', 'rc1');

    $version = (new ConfigVersionSource)->version();

    expect($version->major)->toBe('3')
        ->and($version->minor)->toBe('4')
        ->and($version->patch)->toBe('5')
        ->and($version->status)->toBe('rc1');
});

it('falls back to 0.0.0 when the prefix is empty', function () {
    config()->set('version', []);

    $version = (new ConfigVersionSource)->version();

    expect((string) $version)->toBe('0.0.0');
});

it('honours a custom prefix', function () {
    config()->set('myapp.major', '9');
    config()->set('myapp.minor', '8');
    config()->set('myapp.patch', '7');
    config()->set('myapp.status', 'alpha');

    $version = (new ConfigVersionSource('myapp'))->version();

    expect((string) $version)->toBe('9.8.7-alpha');
});

it('coerces integer config values to strings', function () {
    config()->set('version.major', 1);
    config()->set('version.minor', 2);
    config()->set('version.patch', 3);

    $version = (new ConfigVersionSource)->version();

    expect($version->major)->toBe('1')
        ->and($version->minor)->toBe('2')
        ->and($version->patch)->toBe('3');
});
