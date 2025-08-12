<?php

namespace Novay\KunciSql\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Novay\KunciSql\Helpers\KunciSql;

/**
 * Artisan command to re-encrypt columns in a specified table.
 *
 * This command allows re-encryption of data in a given column of a table,
 * with an option to use deterministic encryption for searchable columns.
 *
 * @package Novay\KunciSql\Commands
 */
class ReEncryptCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kunci-sql:re-encrypt 
                            {table : Nama tabel} 
                            {column : Nama kolom} 
                            {--searchable : Gunakan enkripsi deterministic untuk kolom searchable}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-encrypt data terenkripsi pada kolom tertentu di tabel';

    /**
     * Execute the console command.
     *
     * Retrieves all rows from the specified table and column, decrypts the existing
     * values, re-encrypts them based on the --searchable option, and updates the
     * database with the new encrypted values.
     *
     * @return int The exit code (0 for success).
     */
    public function handle(): int
    {
        $table = $this->argument('table');
        $column = $this->argument('column');
        $useDeterministic = $this->option('searchable');

        $this->info("Re-encrypt kolom '{$column}' pada tabel '{$table}' menggunakan " . 
            ($useDeterministic ? "enkripsi deterministic" : "enkripsi standar"));

        $rows = DB::table($table)->select('id', $column)->get();

        foreach ($rows as $row) {
            try {
                $plain = KunciSql::decrypt($row->{$column});
                if ($useDeterministic) {
                    $encrypted = KunciSql::encryptDeterministic($plain);
                } else {
                    $encrypted = KunciSql::encrypt($plain);
                }
                DB::table($table)->where('id', $row->id)->update([$column => $encrypted]);
            } catch (\Throwable $e) {
                $this->error("Gagal re-encrypt ID {$row->id}: " . $e->getMessage());
            }
        }

        $this->info("Re-encrypt selesai untuk kolom {$column} di tabel {$table}.");
        return self::SUCCESS;
    }
}