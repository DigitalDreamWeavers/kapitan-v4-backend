<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Folder extends Model
{
    use HasTenantScope, SoftDeletes;
    protected $fillable = [
        'name',
        'owner_id',
        'parent_id',
        'barangay_profile_id',
    ];

    /**
     * Get the owner of the folder.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the parent folder.
     */
    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    /**
     * Get the files in the folder.
     */
    public function files()
    {
        return $this->hasMany(File::class, 'folder_id');
    }

    /**
     * Get the subfolders within the folder.
     */
    public function folders()
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    /**
     * Get the barangay profile associated with the folder.
     */
    public function barangayProfile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }
}
