<?php

namespace Novay\KunciSql\Builder;

use Illuminate\Database\Eloquent\Builder;
use Novay\KunciSql\Helpers\KunciSql;

/**
 * Extended Eloquent Builder with encryption support for query operations.
 *
 * This class extends the default Laravel Eloquent Builder to handle encrypted
 * attributes in WHERE clauses, utilizing deterministic encryption for searchable
 * encrypted fields.
 *
 * @package Novay\KunciSql
 */
class EncryptedBuilder extends Builder
{
    /**
     * Add a basic where clause to the query.
     *
     * If the column is encrypted and searchable, the value will be deterministically
     * encrypted before being used in the query. Supports both standard
     * where(column, operator, value) and shorthand where(column, value) syntax.
     *
     * @param string $column The column name to query.
     * @param mixed  $operator The operator to use (e.g., '=', '>', '<', etc.), defaults to '=' if omitted.
     * @param mixed  $value The value to compare against, encrypted if the column is encrypted and searchable.
     * @param string $boolean The boolean operator ('and' or 'or'), defaults to 'and'.
     *
     * @return $this
     */
    public function where($column, $operator = null, $value = null, $boolean = 'and')
    {
        // Jika dipanggil dengan 2 argumen: where('column', 'value')
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        // Cek apakah model punya trait HasEncryptedAttributes & kolom searchable
        $model = $this->getModel();
        if (method_exists($model, 'isEncrypted') && method_exists($model, 'isSearchable')) {
            if ($model->isEncrypted($column) && $model->isSearchable($column)) {
                // Encrypt deterministik nilai sebelum query
                $value = KunciSql::encryptDeterministic($value);
            }
        }

        return parent::where($column, $operator, $value, $boolean);
    }
}