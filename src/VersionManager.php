<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version;

use OtherCode\Laravel\Version\Contracts\VersionSource;

/**
 * Class VersionManager
 *
 * Thin application service that delegates version resolution to an
 * injected {@see VersionSource}. Keeping the source behind a port
 * lets deploy pipelines choose how the version is surfaced
 * (`VERSION` file, env var, git tag, …) without the consumer knowing
 * any of that detail.
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
final class VersionManager
{
    public function __construct(
        private readonly VersionSource $source,
    ) {}

    public function version(): SemanticVersion
    {
        return $this->source->version();
    }
}
