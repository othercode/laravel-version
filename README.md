# Laravel Version

A tiny port-adapter version resolver for Laravel apps. Pluggable sources: `VERSION` file, env var, or git tag.

```
composer require othercode/laravel-version
```

- PHP **^8.3**
- Laravel **^11.0 || ^12.0**

## Usage

Resolve the current application version through the container:

```php
use OtherCode\Laravel\Version\VersionManager;

$version = app(VersionManager::class)->version();

(string) $version;  // "1.2.3-beta"
$version->major;    // "1"
$version->minor;    // "2"
$version->patch;    // "3"
$version->status;   // "beta"
```

## Choosing a source

Configure via `config/version.php` (publish with `php artisan vendor:publish --tag=version-config`) or env vars:

```env
VERSION_SOURCE=file        # file | env | git
VERSION_FILE_PATH=VERSION  # used when VERSION_SOURCE=file
VERSION_ENV_KEY=version.value
APP_VERSION=v1.2.3-beta    # used when VERSION_SOURCE=env
```

### `file` (default)

Reads a plain-text `VERSION` file at the app base path. Great for build-time injection:

```
# build.sh
echo "v$(git describe --tags --abbrev=0 | sed 's/^v//')" > VERSION
```

### `env`

Reads `config('version.value')`, typically fed by `APP_VERSION`. Ideal for platforms like Laravel Cloud where the deploy system injects the release tag as an environment variable. Laravel Cloud does **not** auto-inject a version — set `APP_VERSION` per release in the dashboard.

### `git`

Runs `git describe --tags --abbrev=0` via Symfony Process. Useful in **dev** and **CI build steps**, not in container runtimes: Docker images built from your repo typically do not ship the `.git` directory, so this adapter will fall back to `v0.0.0-dev` in production.

## Using a custom source

Bind your own adapter anywhere (e.g. in a service provider):

```php
use OtherCode\Laravel\Version\Contracts\VersionSource;
use OtherCode\Laravel\Version\SemanticVersion;

$this->app->singleton(VersionSource::class, fn () => new class implements VersionSource {
    public function version(): SemanticVersion {
        return SemanticVersion::fromString('1.0.0');
    }
});
```

## Semantic version value object

`SemanticVersion` is a tiny immutable VO that parses `[v]MAJOR[.MINOR[.PATCH]][-STATUS]`:

```php
use OtherCode\Laravel\Version\SemanticVersion;

SemanticVersion::fromString('v2.5.0-rc1');
SemanticVersion::fromString('2.5');       // pads MINOR/PATCH with "0"
SemanticVersion::fromString('');          // throws InvalidArgumentException
```
