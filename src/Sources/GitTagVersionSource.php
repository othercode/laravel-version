<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Sources;

use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;
use Symfony\Component\Process\Process;

/**
 * Class GitTagVersionSource
 *
 * Reads the version from `git describe --tags --abbrev=0`. Intended
 * for development or CI build steps — container runtimes typically
 * do not ship a `.git` directory and will fall back to `v0.0.0-dev`.
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
final class GitTagVersionSource implements VersionSource
{
    private const string FALLBACK = 'v0.0.0-dev';

    public function version(): SemanticVersion
    {
        $process = new Process(['git', 'describe', '--tags', '--abbrev=0']);
        $process->run();

        $tag = trim($process->getOutput());

        return SemanticVersion::fromString($tag !== '' ? $tag : self::FALLBACK);
    }
}
