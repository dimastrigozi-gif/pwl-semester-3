<?php

namespace App\Console\Commands;

use App\Shared\Helpers\UnicodeSanitizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanUnicodeData extends Command
{
    protected $signature = 'arena:clean-unicode {--dry-run : Tampilkan perubahan tanpa menyimpan}';

    protected $description = 'Bersihkan karakter U+FFFD dan teks ter-encode ganda dari seluruh kolom teks database.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $totalRows = 0;
        $totalCells = 0;
        $summary = [];

        foreach (Schema::getTables() as $tableDefinition) {
            $table = $tableDefinition['name'];
            $columns = collect(Schema::getColumns($table))
                ->filter(fn (array $column) => $this->isTextColumn($column))
                ->pluck('name')
                ->all();

            if ($columns === []) {
                continue;
            }

            $primary = collect(Schema::getIndexes($table))
                ->first(fn (array $index) => ($index['primary'] ?? false) === true);

            $keys = $primary['columns'] ?? [];

            if ($keys === [] && Schema::hasColumn($table, 'id')) {
                $keys = ['id'];
            }

            if ($keys === []) {
                $this->warn("Lewati tabel {$table}: tidak ada primary key.");

                continue;
            }

            $selected = array_values(array_unique(array_merge($keys, $columns)));
            $tableRows = 0;
            $tableCells = 0;

            foreach (DB::table($table)->select($selected)->cursor() as $row) {
                $original = (array) $row;
                $updates = [];

                foreach ($columns as $column) {
                    $value = $original[$column] ?? null;

                    if (! is_string($value)) {
                        continue;
                    }

                    $clean = UnicodeSanitizer::clean($value);

                    if ($clean !== $value) {
                        $updates[$column] = $clean;
                    }
                }

                if ($updates === []) {
                    continue;
                }

                if (! $dryRun) {
                    $query = DB::table($table);

                    foreach ($keys as $key) {
                        $query->where($key, $original[$key]);
                    }

                    $query->update($updates);
                }

                $tableRows++;
                $tableCells += count($updates);
            }

            if ($tableRows > 0) {
                $summary[] = [$table, $tableRows, $tableCells];
                $totalRows += $tableRows;
                $totalCells += $tableCells;
            }
        }

        if ($summary === []) {
            $this->info('Tidak ada data yang perlu dibersihkan.');

            return self::SUCCESS;
        }

        $this->table(['Tabel', 'Baris', 'Kolom'], $summary);
        $this->info(sprintf(
            '%s: %d baris, %d kolom diperbarui.',
            $dryRun ? 'Dry-run' : 'Selesai',
            $totalRows,
            $totalCells
        ));

        return self::SUCCESS;
    }

    private function isTextColumn(array $column): bool
    {
        $type = strtolower((string) ($column['type_name'] ?? $column['type'] ?? ''));

        return preg_match('/(?:char|text|enum|set|json)/', $type) === 1;
    }
}
