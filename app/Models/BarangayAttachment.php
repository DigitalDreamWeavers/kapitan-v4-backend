<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayAttachmentObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayAttachment extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'barangay_profile_id',
        'module_type',
        'module_id',
        'name',
        'description',
        'path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    
    public $searchFields = [
        'name' => ':name',
        'description' => ':description'
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'moduleType' => ':module_type',
        'moduleId' => ':module_id'

    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function module()
    {
        return $this->morphTo();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function fileDetails()
    {
        return $this->hasOne(File::class, 'path');
    }

    public function toArray()
    {
        $arr = [
            'name' => $this->name,
            'description' => $this->description,
            'original_name' => $this->original_name,
            'type' => $this->type,
            'path' => env('CDN_URL') . '/storage/' . $this->path,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (
            request()->has('resident-attachments-related') ||
            request()->has('establishment-attachments-related') ||
            request()->has('building-attachments-related')
        ):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;

        return $arr;
    }

    public function toArrayResidentAttachmentsRelated()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'original_name' => $this->original_name
        ];
    }


    public function toArrayEstablishmentAttachmentsRelated()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'original_name' => $this->original_name
        ];
    }

    public function toArrayBuildingAttachmentsRelated()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'original_name' => $this->original_name
        ];
    }
}
