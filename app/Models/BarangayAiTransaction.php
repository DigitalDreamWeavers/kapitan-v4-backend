<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayAiTransaction extends Model
{
    use HasTenantScope, SoftDeletes;

    protected $fillable = [
        'barangay_profile_id',
        'amount',
        'message',

        'created_by',
        'updated_by',
        'deleted_by'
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
            'amount' => $this->id,
            'message' => $this->message,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
