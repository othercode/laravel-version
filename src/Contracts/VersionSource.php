<?php

declare(strict_types=1);

namespace OtherCode\Laravel\Version\Contracts;

use OtherCode\Laravel\Version\SemanticVersion;

/**
 * Interface VersionSource
 *
 * @author Unay Santisteban <usantisteban@othercode.io>
 */
interface VersionSource
{
    public function version(): SemanticVersion;
}
