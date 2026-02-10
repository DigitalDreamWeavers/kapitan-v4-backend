<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

$barangayId = 1;

echo "=== DEBUGGING PERMISSIONS ===\n\n";

// Get admin user
$user = User::where('username', 'admin')->first();
if (!$user) {
    echo "❌ Admin user not found!\n";
    exit;
}

echo "User: {$user->username} (ID: {$user->id})\n";
echo "Role ID: {$user->role_id}\n\n";

// Get role
$role = Role::find($user->role_id);
if ($role) {
    echo "Role: {$role->name}\n\n";
} else {
    echo "❌ No role assigned!\n\n";
}

// Check specific permissions
$neededPermissions = [
    'manage barangay puroks',
    'manage barangay streets',
    'manage barangay residents',
];

echo "--- Permission Status ---\n";
foreach ($neededPermissions as $permName) {
    $hasPerm = $user->permissions()
        ->where('name', $permName)
        ->where('barangay_profile_id', $barangayId)
        ->exists();
    
    $status = $hasPerm ? "✅ HAS" : "❌ MISSING";
    echo "$status: $permName\n";
}

echo "\n--- All User Permissions ---\n";
$userPerms = $user->permissions()->get();
if ($userPerms->isEmpty()) {
    echo "(No permissions found)\n";
} else {
    foreach ($userPerms as $perm) {
        echo "- {$perm->name}\n";
    }
}

echo "\n--- All Permissions in DB ---\n";
$allPerms = Permission::all();
foreach ($allPerms as $perm) {
    echo "- {$perm->name} (Barangay: {$perm->barangay_profile_id})\n";
}
