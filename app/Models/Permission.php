<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasTenantScope;
    protected $fillable = ['name', 'barangay_profile_id'];

    /**
     * The roles that belong to the permission.
     */

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_permissions');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'barangay_profile_id' => $this->barangay_profile_id,
        ];
    }
}
