<?php

namespace App\Console\Commands;

use App\Models\BarangayProfile;
use Illuminate\Console\Command;

class AssignPermissionToRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:assign-permission-to-role';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign a permission to a role across all tenants, creating them if necessary';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $roleName = $this->ask('Enter the role name (e.g., system admin)');
        $permissionName = $this->ask('Enter the permission name (e.g., manage residents)');

        $tenants = BarangayProfile::all();

        foreach ($tenants as $tenant) {
            $this->info("➡ Processing tenant: {$tenant->name} ({$tenant->code})");

            // Create or find permission
            $permission = $tenant->permissions()->firstOrCreate(['name' => $permissionName]);

            // Create or find role
            $role = $tenant->roles()->firstOrCreate(['name' => $roleName]);

            // Assign permission if not already assigned
            if (!$role->hasPermissionTo($permission->name, $tenant->id)) {
                $role->assignPermission($permission->name, $tenant->id);
                $this->info("✅ Assigned permission '{$permissionName}' to role '{$roleName}'");
            } else {
                $this->info("✔ Role '{$roleName}' already has permission '{$permissionName}'");
            }

        }

        $this->info('🎉 Done assigning permissions to role across all tenants.');
    }
}
