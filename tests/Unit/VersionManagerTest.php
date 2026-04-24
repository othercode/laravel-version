<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;
use OtherCode\Laravel\Version\VersionManager;

it('delegates to the injected source and returns whatever the source returns', function () {
    $source = new class implements VersionSource
    {
        public function version(): SemanticVersion
        {
            return new SemanticVersion('2', '5', '0', 'beta');
        }
    };

    $manager = new VersionManager($source);
    $version = $manager->version();

    expect($version->major)->toBe('2')
        ->and($version->minor)->toBe('5')
        ->and($version->patch)->toBe('0')
        ->and($version->status)->toBe('beta')
        ->and((string) $version)->toBe('2.5.0-beta');
});
