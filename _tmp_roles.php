<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Modules\Authentication\Models\User::where('email', 'admin@arenahub.id')->first();

echo "=== User Role Analysis ===" . PHP_EOL;
echo "Email: admin@arenahub.id" . PHP_EOL;
echo "Database role column: " . $user->role . PHP_EOL;
echo "Database roles column: "; print_r($user->roles);
echo "allRoles(): "; print_r($user->allRoles());
echo "hasRole('super_admin'): " . ($user->hasRole('super_admin') ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole(['super_admin']): " . ($user->hasAnyRole(['super_admin']) ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole(['organizer']): " . ($user->hasAnyRole(['organizer']) ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole(['peserta']): " . ($user->hasAnyRole(['peserta']) ? 'true' : 'false') . PHP_EOL;

// Test a regular user
$regular = App\Modules\Authentication\Models\User::where('email', 'user@arenahub.id')->first();
echo PHP_EOL . "=== Regular User (user@arenahub.id) ===" . PHP_EOL;
echo "Database role column: " . $regular->role . PHP_EOL;
echo "Database roles column: "; print_r($regular->roles);
echo "allRoles(): "; print_r($regular->allRoles());
echo "hasRole('organizer'): " . ($regular->hasRole('organizer') ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole(['organizer']): " . ($regular->hasAnyRole(['organizer']) ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole(['peserta']): " . ($regular->hasAnyRole(['peserta']) ? 'true' : 'false') . PHP_EOL;
