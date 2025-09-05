<?php

namespace App\Models;

use App\HasTenantScope;
use App\Observers\BarangayContentObserver as Observer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayContent extends Model
{
    use HasTenantScope, SoftDeletes, Observer;
    protected $fillable = [
        'barangay_profile_id',
        'content',
        'introduction',
        'chairman_message',
        'history_heritage',
        'quick_facts',
        'notice_boards',
        'trivias',
        'tourists_spots',
        'news',
        'socials',
        'adjacent_locations',
        'location_and_physical_features',
        'facilities',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'quick_facts' => 'json',
        'notice_boards' => 'json',
        'trivias' => 'json',
        'tourists_spots' => 'json',
        'news' => 'json',
        'socials' => 'json',
        'adjacent_locations' => 'json',
        'facilities' => 'json',
    ];

    public $noticeBoardCategories = [
        1 => 'Programs & Projects',
        2 => 'Executive Order',
        3 => 'Ordinance',
        4 => 'Resolution',
        5 => 'Full Disclosure',
        6 => 'Bid & Awards',
    ];

    public $bidStages = [
        1 => 'Invitation to Bid',
        2 => 'Opening of Bids',
        3 => 'Notice of Award',
        4 => 'Notice to Proceed',
    ];

    public function barangayProfile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'barangay_profile_id' => $this->barangay_profile_id,
            'chairman_message' => $this->chairman_message,
            'history_heritage' => $this->history_heritage,
            'quick_facts' => $this->quick_facts,
            'notice_boards' => $this->notice_boards,
            'trivias' => $this->trivias,
            'tourists_spots' => $this->tourists_spots,
            'news' => $this->news,
            'socials' => $this->socials,
            'adjacent_locations' => $this->adjacent_locations,
            'content' => $this->content,
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : null,
            'updated_by' => $this->updatedBy ? $this->updatedBy->profile->fullName() : null,
            'deleted_by' => $this->deletedBy ? $this->deletedBy->profile->fullName() : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
