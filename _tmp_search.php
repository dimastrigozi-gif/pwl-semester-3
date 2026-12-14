<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$db = Illuminate\Support\Facades\DB::connection();
$tables = collect($db->select('SHOW TABLES'))->map(fn($r) => array_values((array)$r)[0]);

foreach ($tables as $table) {
    $cols = collect($db->select("SHOW COLUMNS FROM `$table`"))->map(fn($c) => (array)$c);
    $textCols = $cols->filter(fn($c) => preg_match('/char|text|json/i', $c['Type']))->pluck('Field');
    foreach ($textCols as $col) {
        $rows = $db->table($table)->whereRaw("`$col` LIKE ?", ['%prapatan%'])
            ->orWhereRaw("`$col` LIKE ?", ['%go home%'])->get();
        if ($rows->count()) {
            echo "MATCH $table.$col: ".$rows->count().PHP_EOL;
            echo $rows->toJson().PHP_EOL;
        }
    }
}
echo "DONE\n";
