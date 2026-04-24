<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\Sources\FileVersionSource;
use OtherCode\Laravel\Version\Tests\TestCase;

uses(TestCase::class);

it('reads the version from a VERSION file at base path', function () {
    $path = base_path('VERSION');
    file_put_contents($path, "v7.8.9-alpha\n");

    try {
        $version = (new FileVersionSource)->version();

        expect($version->major)->toBe('7')
            ->and($version->minor)->toBe('8')
            ->and($version->patch)->toBe('9')
            ->and($version->status)->toBe('alpha');
    } finally {
        @unlink($path);
    }
});

it('falls back to v0.0.0-dev when the file does not exist', function () {
    $version = (new FileVersionSource('DOES_NOT_EXIST'))->version();

    expect((string) $version)->toBe('0.0.0-dev');
});

it('falls back to v0.0.0-dev when the file is empty', function () {
    $path = base_path('VERSION');
    file_put_contents($path, "   \n");

    try {
        $version = (new FileVersionSource)->version();

        expect((string) $version)->toBe('0.0.0-dev');
    } finally {
        @unlink($path);
    }
});
