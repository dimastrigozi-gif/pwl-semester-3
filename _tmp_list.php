<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (App\Models\Tournament::orderBy('id')->get(['id','title','package','status','game']) as $t) {
    echo $t->id.' | '.$t->title.' | '.$t->package.' | '.$t->status.' | '.$t->game.PHP_EOL;
}
