<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayVoterFile extends Model
{
    use HasTenantScope, SoftDeletes;

    protected $table = 'barangay_voters_file';

    protected $fillable = [
        'barangay_profile_id',
        'file_name',
        'file_path',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public $statuses = [
        1 => 'Pending',
        2 => 'Active',
        3 => 'Removed'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'barangay_profile_id' => $this->barangay_profile_id,
            'file_name' => $this->file_name,
            'file_path' => $this->file_path,
            'status' => $this->statuses[$this->status] ?? 'Unknown',
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'deleted_by' => $this->deleted_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at
        ];
    }
}
