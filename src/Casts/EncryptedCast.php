<?php

namespace Novay\KunciSql\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Novay\KunciSql\Helpers\KunciSql;

/**
 * Custom Eloquent cast for automatic encryption and decryption of attributes.
 *
 * This class implements the CastsAttributes interface to handle encryption and
 * decryption of model attributes transparently during database operations.
 *
 * @package Novay\KunciSql\Casts
 */
class EncryptedCast implements CastsAttributes
{
    /**
     * Retrieve the decrypted value from the database.
     *
     * This method is called when retrieving an attribute value from the database.
     * It decrypts the stored value using the KunciSql helper.
     *
     * @param mixed $model The model instance.
     * @param string $key The attribute name.
     * @param mixed $value The raw value from the database (encrypted).
     * @param array $attributes All attributes of the model.
     *
     * @return mixed The decrypted value.
     */
    public function get($model, string $key, $value, array $attributes)
    {
        return KunciSql::decrypt($value);
    }

    /**
     * Set the encrypted value before saving to the database.
     *
     * This method is called when setting an attribute value before saving to the database.
     * It encrypts the provided value using the KunciSql helper.
     *
     * @param mixed $model The model instance.
     * @param string $key The attribute name.
     * @param mixed $value The value to be encrypted.
     * @param array $attributes All attributes of the model.
     *
     * @return mixed The encrypted value.
     */
    public function set($model, string $key, $value, array $attributes)
    {
        return KunciSql::encrypt($value);
    }
}