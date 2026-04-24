<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;
use OtherCode\Laravel\Version\VersionManager;

it('version() returns a SemanticVersion resolved via the container', function () {
    $result = version();

    expect($result)->toBeInstanceOf(SemanticVersion::class)
        ->and($result)->toEqual(app(VersionManager::class)->version());
});

it('version() matches whatever the bound source returns', function () {
    config()->set('version.source', 'config');
    config()->set('version.major', '2');
    config()->set('version.minor', '7');
    config()->set('version.patch', '1');
    config()->set('version.status', 'beta');

    // Force re-resolution after config override.
    app()->forgetInstance(VersionSource::class);
    app()->forgetInstance(VersionManager::class);

    expect((string) version())->toBe('2.7.1-beta');
});
