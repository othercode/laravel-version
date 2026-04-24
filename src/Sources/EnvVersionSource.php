<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Sources;

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;

/**
 * Class EnvVersionSource
 *
 * Reads the version from a Laravel config key (typically populated
 * from an env var like `APP_VERSION`). Useful for platforms where
 * the deploy system injects the release tag via environment.
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
final class EnvVersionSource implements VersionSource
{
    private const string FALLBACK = 'v0.0.0-dev';

    public function __construct(
        private readonly string $configKey = 'version.value',
    ) {}

    public function version(): SemanticVersion
    {
        $value = trim((string) config($this->configKey));

        return SemanticVersion::fromString($value !== '' ? $value : self::FALLBACK);
    }
}
