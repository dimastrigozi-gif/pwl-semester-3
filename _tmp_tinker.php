<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Modules\Authentication\Models\User::where('email', 'admin@arenahub.id')->first();

echo "role: " . $user->role . PHP_EOL;
echo "roles: ";
print_r($user->roles);
echo "allRoles: ";
print_r($user->allRoles());
echo "hasRole super_admin: " . ($user->hasRole('super_admin') ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole [super_admin]: " . ($user->hasAnyRole(['super_admin']) ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole [organizer]: " . ($user->hasAnyRole(['organizer']) ? 'true' : 'false') . PHP_EOL;
echo "hasAnyRole [peserta]: " . ($user->hasAnyRole(['peserta']) ? 'true' : 'false') . PHP_EOL;
