<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Sources;

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;

/**
 * Class FileVersionSource
 *
 * Reads the version from a plain-text file (e.g. `VERSION`) at the
 * application base path. Falls back to `v0.0.0-dev` when the file is
 * missing or empty.
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
final class FileVersionSource implements VersionSource
{
    private const string FALLBACK = 'v0.0.0-dev';

    public function __construct(
        private readonly string $path = 'VERSION',
    ) {}

    public function version(): SemanticVersion
    {
        $fullPath = base_path($this->path);

        $value = is_file($fullPath) ? trim((string) file_get_contents($fullPath)) : '';

        return SemanticVersion::fromString($value !== '' ? $value : self::FALLBACK);
    }
}
