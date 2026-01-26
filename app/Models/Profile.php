<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\ProfileObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class Profile extends Model
{
    use Observer, SoftDeletes, HasTenantScope;

    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'photo',
        'registrant_photo',
        'valid_id_photo',
        'barangay_profile_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The user that belongs to the profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barangayProfile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function fullName($format = 'L, F M')
    {
        switch ($format):

            case 'L, F M':
                return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? ' ' . $this->middle_name : '');

            case 'F M L':
                return $this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name;

            case 'L, F MI':
                return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? (' ' . $this->middle_name[0] . '.') : '');

            default:
                return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? ' ' . $this->middle_name : '');
        endswitch;
    }

    public function toArray(): array
    {

        return [
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'full_name' => $this->fullName(),
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
        ];
    }
}
