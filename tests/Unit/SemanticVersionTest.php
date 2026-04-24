<?php

declare(strict_types=1);

use OtherCode\Laravel\Version\SemanticVersion;

it('parses a simple MAJOR.MINOR.PATCH', function () {
    $version = SemanticVersion::fromString('1.2.3');

    expect($version->major)->toBe('1')
        ->and($version->minor)->toBe('2')
        ->and($version->patch)->toBe('3')
        ->and($version->status)->toBe('');
});

it('strips a leading v or V', function (string $raw) {
    $version = SemanticVersion::fromString($raw);

    expect($version->major)->toBe('2')
        ->and($version->minor)->toBe('5')
        ->and($version->patch)->toBe('0');
})->with([
    'lowercase' => 'v2.5.0',
    'uppercase' => 'V2.5.0',
]);

it('captures a prerelease/status suffix', function (string $raw, string $expectedStatus) {
    $version = SemanticVersion::fromString($raw);

    expect($version->status)->toBe($expectedStatus);
})->with([
    'beta' => ['v1.0.0-beta', 'beta'],
    'rc1' => ['3.1.4-rc1', 'rc1'],
    'dev' => ['v0.0.0-dev', 'dev'],
    'none' => ['2.0.0', ''],
]);

it('pads missing segments with 0', function (string $raw, string $major, string $minor, string $patch) {
    $version = SemanticVersion::fromString($raw);

    expect($version->major)->toBe($major)
        ->and($version->minor)->toBe($minor)
        ->and($version->patch)->toBe($patch);
})->with([
    'only major' => ['v4', '4', '0', '0'],
    'major.minor' => ['v4.2', '4', '2', '0'],
]);

it('rejects an empty string', function () {
    expect(fn () => SemanticVersion::fromString('   '))->toThrow(InvalidArgumentException::class);
});

it('renders back to the canonical form via toString', function () {
    $version = new SemanticVersion('1', '2', '3', 'beta');

    expect((string) $version)->toBe('1.2.3-beta');
});

it('omits the status separator when status is empty', function () {
    $version = new SemanticVersion('1', '2', '3');

    expect((string) $version)->toBe('1.2.3');
});
