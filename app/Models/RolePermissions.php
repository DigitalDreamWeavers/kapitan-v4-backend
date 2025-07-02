<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermissions extends Model
{
    protected $table = 'roles_permissions';

    protected $fillable = ['role_id', 'permission_id'];

    /**
     * The role that belongs to the permission.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * The permission that belongs to the role.
     */
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}
