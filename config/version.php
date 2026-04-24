<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Version Source
    |--------------------------------------------------------------------------
    |
    | Which adapter should resolve the running application version.
    | Supported: "file", "env", "git".
    |
    */

    'source' => env('VERSION_SOURCE', 'file'),

    /*
    |--------------------------------------------------------------------------
    | File Adapter
    |--------------------------------------------------------------------------
    |
    | Path (relative to `base_path()`) of the plain-text file holding the
    | version string. Used when `source` is `file`.
    |
    */

    'file_path' => env('VERSION_FILE_PATH', 'VERSION'),

    /*
    |--------------------------------------------------------------------------
    | Env Adapter
    |--------------------------------------------------------------------------
    |
    | Config key read by `EnvVersionSource`. Defaults to the `value` key
    | below, which is sourced from `APP_VERSION`.
    |
    */

    'env_key' => env('VERSION_ENV_KEY', 'version.value'),

    'value' => env('APP_VERSION', 'v0.0.0-dev'),

];
