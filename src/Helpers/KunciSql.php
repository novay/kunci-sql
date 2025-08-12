<?php

namespace Novay\KunciSql\Helpers;

use Novay\Kunci\Facades\Kunci;

/**
 * Helper class for encryption and decryption of database fields using novay/kunci.
 *
 * This class provides static methods to handle encryption and decryption operations,
 * integrating with the Kunci facade for secure data handling in the database context.
 *
 * @package Novay\KunciSql\Helpers
 */
class KunciSql
{
    /**
     * Encrypt a given value.
     *
     * This method encrypts the provided value using the Kunci facade. Returns null
     * if the input value is null.
     *
     * @param mixed $value The value to encrypt.
     *
     * @return string|null The encrypted value or null if the input is null.
     */
    public static function encrypt(mixed $value): ?string
    {
        if (is_null($value)) {
            return null;
        }
        
        return Kunci::encrypt($value);
    }

    /**
     * Decrypt a given value.
     *
     * This method decrypts the provided encrypted value using the Kunci facade.
     * Returns null if the input value is null.
     *
     * @param string|null $value The encrypted value to decrypt.
     *
     * @return mixed The decrypted value or null if the input is null.
     */
    public static function decrypt(?string $value): mixed
    {
        if (is_null($value)) {
            return null;
        }
        
        return Kunci::decrypt($value);
    }

    /**
     * Encrypt a value deterministically.
     *
     * This method performs deterministic encryption on the provided data using
     * the Kunci facade, ensuring consistent output for the same input.
     *
     * @param string $data The data to encrypt deterministically.
     *
     * @return string The deterministically encrypted value.
     */
    public static function encryptDeterministic(string $data): string
    {
        return Kunci::encryptDeterministic($data);
    }

    /**
     * Decrypt a deterministically encrypted value.
     *
     * This method decrypts a value that was encrypted deterministically using
     * the Kunci facade. Returns false if decryption fails.
     *
     * @param string $encryptedData The deterministically encrypted data.
     *
     * @return string|false The decrypted value or false on failure.
     */
    public static function decryptDeterministic(string $encryptedData): string|false
    {
        return Kunci::decryptDeterministic($encryptedData);
    }
}