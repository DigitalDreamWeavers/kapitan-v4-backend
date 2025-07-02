<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangaySmsCredit extends Model
{
    use SoftDeletes, HasTenantScope;
    protected $fillable = [
        'code',
        'barangay_profile_id',
        'credit_date',
        'credit_mode',
        'amount',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $searchFields = [];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'creditDate' => ':credit_date',
        'created' => ':created_at'
    ];

    public $creditModeOptions = [
        1 => 'REPLENISH',
        2 => 'WITDRAWAL'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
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
        $arr = [
            'code' => $this->code,
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_mode' => [
                'id' => $this->credit_mode,
                'name' => $this->creditModeOptions[$this->credit_mode]
            ],
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
        ];

        if (request()->has('admin-barangay-sms-credits-related')):
            $arr['id'] = $this->id;
            $arr['created_by'] = $this->createdBy->account;
        endif;

        return $arr;
    }

    public function toArrayAdminBarangaySmsCreditsRelated()
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'amount' => $this->amount,
            'credit_date' => $this->credit_date,
            'credit_mode' => [
                'id' => $this->credit_mode,
                'name' => $this->creditModeOptions[$this->credit_mode]
            ],
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'created_by' => $this->createdBy->account,
        ];
    }
}
