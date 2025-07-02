<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasTenantScope;
    protected $fillable = [
        'name',
        'owner_id',
        'folder_id',
        'mime_type',
        'size',
        'path',
        'barangay_profile_id',
    ];

    /**
     * Get the owner of the file.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the folder that contains the file.
     */
    public function folder()
    {
        return $this->belongsTo(Folder::class, 'folder_id');
    }

    /**
     * Get the barangay profile associated with the file.
     */
    public function barangayProfile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }
}
