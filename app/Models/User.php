<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Profile;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Tenant\BarangayProfile;
use Illuminate\Notifications\Notifiable;
use App\Observers\UserObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes, Observer;

    protected static function booted()
    {
        static::addGlobalScope('barangay profile', function (Builder $builder) {
            $builder->whereHas('profile', function ($query) {
                $query->when(tenant('id'), function ($query) {
                    $query->where('barangay_profile_id', tenant('id'));
                });
            });
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role_id',
        'profile_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The role that belongs to the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * The profile that belongs to the user.
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * The permissions that belong to the user.
     */

    public function permissions()
    {
        return $this->role->permissions();
    }

    public function activities()
    {
        return $this->hasMany(Activity::class, 'created_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function hasPermission($permission)
    {
        return $this->permissions()->contains('name', $permission);
    }

    public function assignRole($roleName, $barangayProfileId = null)
    {
        $profileId = tenant('id') ?? $barangayProfileId;

        $role = Role::where('name', $roleName)
            ->when($profileId, function ($query, $profileId) {
                return $query->where('barangay_profile_id', $profileId);
            })
            ->first();

        if (!$role) {
            throw new \Exception("Role '{$roleName}' does not exist.");
        }

        $this->role()->associate($role);
        $this->save();

        return $this;
    }


    public function toArray()
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role ? $this->role->name : null,
            'profile' => $this->profile ? $this->profile : null,
            'permissions' => $this->permissions()->pluck('name')->toArray(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    // public function barangayProfile()
    // {
    //     return BarangayProfile::where('is_active', true)->first();
    // }

    public function resetTokens()
    {
        return $this->hasMany(ResetToken::class, 'user_id');
    }
}
