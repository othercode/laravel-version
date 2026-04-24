<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\SemanticVersion;
use OtherCode\Laravel\Version\VersionManager;

if (! function_exists('version')) {
    /**
     * Resolve the application's current {@see SemanticVersion} via the
     * container-bound {@see VersionManager}. Shortcut for
     * `app(VersionManager::class)->version()`.
     */
    function version(): SemanticVersion
    {
        return app(VersionManager::class)->version();
    }
}
