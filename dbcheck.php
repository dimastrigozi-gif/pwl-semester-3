<?php
require 'vendor/autoload.php';

foreach (App\Modules\Authentication\Models\User::all() as $u) {
    echo $u->email . ' -> role: ' . $u->role . PHP_EOL;
    echo '  password starts with: ' . substr($u->password, 0, 10) . PHP_EOL;
    echo '  roles: ' . implode(', ', $u->roles) . PHP_EOL;
    echo PHP_EOL;
}