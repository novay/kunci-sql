<?php

namespace Novay\KunciSql\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Novay\KunciSql\Helpers\KunciSql;

/**
 * Artisan command to re-decrypt encrypted columns in a specified table.
 *
 * This command allows re-decryption of encrypted data in a given column of a table,
 * with an option to use deterministic decryption for searchable columns.
 *
 * @package Novay\KunciSql\Commands
 */
class ReDecryptCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kunci-sql:re-decrypt 
                            {table : Nama tabel} 
                            {column : Nama kolom} 
                            {--searchable : Gunakan dekripsi deterministic untuk kolom searchable}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-decrypt data terenkripsi pada kolom tertentu di tabel';

    /**
     * Execute the console command.
     *
     * Retrieves all rows from the specified table and column, attempts to re-decrypt
     * the values, and outputs the results. Supports both standard and deterministic
     * decryption based on the --searchable option.
     *
     * @return int The exit code (0 for success).
     */
    public function handle(): int
    {
        $table = $this->argument('table');
        $column = $this->argument('column');
        $useDeterministic = $this->option('searchable');

        $this->info("Re-decrypt kolom '{$column}' pada tabel '{$table}' menggunakan " .
            ($useDeterministic ? "dekripsi deterministic" : "dekripsi standar"));

        $rows = DB::table($table)->select('id', $column)->get();

        foreach ($rows as $row) {
            try {
                $encryptedValue = $row->{$column};
                $this->line("Encrypted value for ID {$row->id}: " . $encryptedValue);
        
                if ($useDeterministic) {
                    $plain = KunciSql::decryptDeterministic($encryptedValue);
                } else {
                    $plain = KunciSql::decrypt($encryptedValue);
                }
        
                $this->line("ID {$row->id}: {$plain}");
            } catch (\Throwable $e) {
                $this->error("Gagal re-decrypt ID {$row->id}: " . $e->getMessage());
            }
        }
        
        $this->info("Re-decrypt selesai untuk kolom {$column} di tabel {$table}.");
        return self::SUCCESS;
    }
}