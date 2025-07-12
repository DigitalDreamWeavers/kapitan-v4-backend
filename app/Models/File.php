<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use HasTenantScope, SoftDeletes;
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

    public function toArray()
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "owner_id" => $this->owner_id,
            "folder_id" => $this->folder_id,
            "mime_type" => $this->mime_type,
            "size" => $this->size,
            "path" => getDOAsset($this->path),
            "barangay_prothis_id" => $this->barangay_profile_id,
            "created_at" => $this->created_at->diffForHumans(),
            "updated_at" => $this->updated_at->diffForHumans(),
        ];
    }
}
