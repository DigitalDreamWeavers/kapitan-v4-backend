<?php

namespace App\Models;

use Exception;
use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasTenantScope;
    protected $fillable = ['name', 'barangay_profile_id'];

    /**
     * The permissions that belong to the role.
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'roles_permissions');
    }

    /**
     * The users that belong to the role.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function givePermission(array $permissionNames, $barangayProfileId = null)
    {
        $barangayId = $barangayProfileId ?? tenant('id');

        if (!$barangayId) {
            throw new Exception('Barangay profile ID is required to check permissions.');
        }

        $permissions = Permission::whereIn('name', $permissionNames)
            ->when($barangayId, function ($query) use ($barangayId) {
                $query->where('barangay_profile_id', $barangayId);
            })
            ->get();

        $foundNames = $permissions->pluck('name')->toArray();
        $notFound = array_diff($permissionNames, $foundNames);

        if (!empty($notFound)) {
            throw new Exception('The following permissions do not exist: ' . implode(', ', $notFound));
        }

        $this->permissions()->sync($permissions->pluck('id')->toArray());

        return $this;
    }

    public function assignPermission(String $permissionName, $barangayProfileId = null)
    {
        $barangayId = $barangayProfileId ?? tenant('id');

        if (!$barangayId) {
            throw new Exception('Barangay profile ID is required to check permissions.');
        }

        $exists = $this->hasPermissionTo($permissionName, $barangayId);
        
        if($exists) {
            throw new Exception('Permission already assigned to this role.');
        }

        $permission = Permission::where('name', $permissionName)
            ->where('barangay_profile_id', $barangayId)
            ->first();

        if (!$permission) {
            throw new Exception("Permission '{$permissionName}' does not exist for this barangay.");
        }

        $this->permissions()->attach($permission->id);
    }

    public function hasPermissionTo($permissionName, $barangayProfileId = null)
    {
        $barangayId = $barangayProfileId ?? tenant('id');

        if (!$barangayId) {
            throw new Exception('Barangay profile ID is required to check permissions.');
        }

        return $this->permissions()
            ->where('name', $permissionName)
            ->where('barangay_profile_id', $barangayId)
            ->exists();
    }


    public function revokePermission(array $permissionNames, $barangayProfileId = null)
    {
        $permissions = Permission::whereIn('name', $permissionNames)->when(tenant('id'), function ($query) {
            return $query->where('barangay_profile_id', tenant('id'));
        })->when(
                $barangayProfileId,
                function ($query) use ($barangayProfileId) {
                    return $query->where('barangay_profile_id', $barangayProfileId);
                }
            )->get();

        // Check if any permissions were not found
        $foundNames = $permissions->pluck('name')->toArray();
        $notFound = array_diff($permissionNames, $foundNames);

        if (!empty($notFound)) {
            throw new \Exception("The following permissions do not exist: " . implode(', ', $notFound));
        }

        // Detach all permissions
        $this->permissions()->detach($permissions->pluck('id')->toArray());

        return $this;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'permissions' => $this->permissions->pluck('name')->toArray(),
        ];
    }
}
