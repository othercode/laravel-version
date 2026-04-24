<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Version Source
    |--------------------------------------------------------------------------
    |
    | Which adapter should resolve the running application version.
    | Supported: "file", "env", "git", "config".
    |
    */

    'source' => env('VERSION_SOURCE', 'file'),

    /*
    |--------------------------------------------------------------------------
    | File Adapter
    |--------------------------------------------------------------------------
    |
    | Path (relative to `base_path()`) of the plain-text file holding
    | the version string. Used when `source` is `file`.
    |
    */

    'file_path' => env('VERSION_FILE_PATH', 'VERSION'),

    /*
    |--------------------------------------------------------------------------
    | Env Adapter
    |--------------------------------------------------------------------------
    |
    | Config key read by `EnvVersionSource`. Defaults to the `value`
    | key below, which is sourced from `APP_VERSION`.
    |
    */

    'env_key' => env('VERSION_ENV_KEY', 'version.value'),

    'value' => env('APP_VERSION', 'v0.0.0-dev'),

    /*
    |--------------------------------------------------------------------------
    | Config Adapter
    |--------------------------------------------------------------------------
    |
    | Config key prefix whose children (`major`, `minor`, `patch`,
    | `status`) hold the version fragments. Used when `source` is
    | `config`. The consuming app adds those keys to its own
    | `config/version.php` (or any other config bag).
    |
    */

    'config_prefix' => env('VERSION_CONFIG_PREFIX', 'version'),

];
