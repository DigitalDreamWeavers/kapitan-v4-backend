<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\SmsTransactionObserver as Observer;

class SmsTransaction extends Model
{
    use Observer, HasTenantScope, SoftDeletes;
    public $searchFields = [];

    public $filterFields = [
        'smsCreditId' => ':sms_credit_id'
    ];
    
	public $sortFields = [
        'status' => ':status',
        'created' => ':created_at',
    ];

    public $statuses = [
        1 => 'PENDING',
        2 => 'SENT',
        3 => 'FAILED'
    ];

    public function smsCredit()
    {
        return $this->belongsTo(SmsCredit::class);
    }

    public function toArray()
    {
        $arr = [
            'mobile_number' => $this->mobile_number,
            'message' => $this->message,
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'sent_at' => $this->sent_at,
            'failure_message' => $this->failure_message,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if (request()->has('admin-sms-transactions-related')):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

    public function toArrayAdminSmsTransactionsRelated()
    {
        return [
            'id' => $this->id,
            'mobile_number' => $this->mobile_number,
            'message' => $this->message,
            'status' => [
                'id' => $this->status,
                'name' => $this->statuses[$this->status]
            ],
            'sent_at' => $this->sent_at,
            'failure_message' => $this->failure_message,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
