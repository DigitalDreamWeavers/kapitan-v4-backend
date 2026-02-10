<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Role;

$user = User::where('username', 'admin')->first();

echo "=== USER PERMISSION CHECK ===\n\n";
echo "User: {$user->username}\n";
echo "Role: " . ($user->role->name ?? 'NO ROLE ASSIGNED') . "\n\n";

echo "Permissions:\n";
$perms = $user->role->permissions->pluck('name')->toArray();
foreach ($perms as $perm) {
    echo "  ✅ $perm\n";
}

echo "\n=== CHECK COMPLETE ===\n";
