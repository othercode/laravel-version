<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Sources;

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;

/**
 * Class ConfigVersionSource
 *
 * Builds a {@see SemanticVersion} from four config keys under a given
 * prefix: `{prefix}.major`, `{prefix}.minor`, `{prefix}.patch`, and
 * `{prefix}.status`. Useful when the consuming application wants to
 * hardcode the release fragments in `config/version.php` (classic
 * Akaunting-style) and keep the config file as pure data.
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
final class ConfigVersionSource implements VersionSource
{
    public function __construct(
        private readonly string $prefix = 'version',
    ) {}

    public function version(): SemanticVersion
    {
        return new SemanticVersion(
            (string) config("{$this->prefix}.major", '0'),
            (string) config("{$this->prefix}.minor", '0'),
            (string) config("{$this->prefix}.patch", '0'),
            (string) config("{$this->prefix}.status", ''),
        );
    }
}
