<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Sources\GitTagVersionSource;

it('returns a SemanticVersion instance (falls back to v0.0.0-dev outside a tagged repo)', function () {
    $version = (new GitTagVersionSource)->version();

    expect($version->major)->toBeString()
        ->and($version->minor)->toBeString()
        ->and($version->patch)->toBeString();
});
