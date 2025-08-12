<?php

/**
 * Configuration file for Kunci SQL package.
 *
 * This file contains the configuration settings for the novay/kunci package,
 * specifically related to the encryption key management.
 *
 * @package novay/kunci-sql
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Kunci Key Path
    |--------------------------------------------------------------------------
    | Path ke file kunci yang digunakan oleh novay/kunci.
    | Bisa absolute path atau relative ke base_path().
    |
    | @var string The path to the encryption key file, defaults to a storage path
    | if not set via the KUNCI_KEY_PATH environment variable.
    */
    'key_path' => env('KUNCI_KEY_PATH', storage_path('app/private/.key')),
];