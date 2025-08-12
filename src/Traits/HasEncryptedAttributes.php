<?php

namespace Novay\KunciSql\Traits;

use Novay\KunciSql\Builder\EncryptedBuilder;
use Novay\KunciSql\Helpers\KunciSql;

/**
 * Trait for Eloquent models with automatically encrypted fields.
 *
 * This trait provides functionality to handle encryption and decryption of
 * model attributes transparently, including support for deterministic encryption
 * for searchable fields. It also customizes the Eloquent builder for encrypted queries.
 *
 * @package Novay\KunciSql\Traits
 */
trait HasEncryptedAttributes
{
    /**
     * Get the value of an attribute with automatic decryption if encrypted.
     *
     * If the attribute is marked as encrypted, this method attempts to decrypt
     * the value using the appropriate method (deterministic or standard) based
     * on the field's configuration. Falls back to the original value if decryption fails.
     *
     * @param string $key The attribute name.
     *
     * @return mixed The decrypted value or the original value if not encrypted or decryption fails.
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if ($this->isEncrypted($key) && !is_null($value)) {
            $opts = $this->getEncryptionOptions($key);

            try {
                if (!empty($opts['searchable'])) {
                    return KunciSql::decryptDeterministic($value);
                } else {
                    return KunciSql::decrypt($value);
                }
            } catch (\Throwable) {
                return $value; // fallback jika gagal dekripsi
            }
        }

        return $value;
    }

    /**
     * Set the value of an attribute with automatic encryption if encrypted.
     *
     * If the attribute is marked as encrypted, this method encrypts the value
     * using the appropriate method (deterministic or standard) based on the
     * field's configuration before setting it.
     *
     * @param string $key The attribute name.
     * @param mixed $value The value to set.
     *
     * @return mixed The result of the parent setAttribute call.
     */
    public function setAttribute($key, $value)
    {
        if ($this->isEncrypted($key) && !is_null($value)) {
            $opts = $this->getEncryptionOptions($key);

            if (!empty($opts['searchable'])) {
                $value = KunciSql::encryptDeterministic($value);
            } else {
                $value = KunciSql::encrypt($value);
            }
        }

        return parent::setAttribute($key, $value);
    }

    /**
     * Check if an attribute is encrypted.
     *
     * Determines if the given key is listed in the $encrypted property of the model.
     *
     * @param string $key The attribute name to check.
     *
     * @return bool True if the attribute is encrypted, false otherwise.
     */
    public function isEncrypted(string $key): bool
    {
        return property_exists($this, 'encrypted') 
            && is_array($this->encrypted) 
            && array_key_exists($key, $this->encrypted);
    }

    /**
     * Get the encryption options for a specific attribute.
     *
     * Retrieves the configuration options for an encrypted attribute from the
     * $encrypted property, returning an empty array if not found.
     *
     * @param string $key The attribute name.
     *
     * @return array The encryption options for the attribute.
     */
    protected function getEncryptionOptions(string $key): array
    {
        if ($this->isEncrypted($key)) {
            return $this->encrypted[$key] ?? [];
        }

        return [];
    }

    /**
     * Create a new Eloquent query builder instance.
     *
     * Overrides the default builder to use EncryptedBuilder for handling
     * encrypted query operations.
     *
     * @param mixed $query The base query instance.
     *
     * @return EncryptedBuilder The customized query builder instance.
     */
    public function newEloquentBuilder($query)
    {
        return new EncryptedBuilder($query);
    }

    /**
     * Check if a field is marked as searchable.
     *
     * Determines if the field has a 'searchable' flag set to true in its
     * encryption configuration.
     *
     * @param string $field The field name to check.
     *
     * @return bool True if the field is searchable, false otherwise.
     */
    public function isSearchable(string $field): bool
    {
        if (!property_exists($this, 'encrypted')) {
            return false;
        }

        $config = $this->encrypted[$field] ?? null;

        if (is_array($config) && isset($config['searchable']) && $config['searchable'] === true) {
            return true;
        }

        return false;
    }
}