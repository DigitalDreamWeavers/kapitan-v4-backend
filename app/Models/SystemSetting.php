<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'sms_service',
        'barangay_api_url',
        'barangay_api_code',
        'diafaan_otp_host',
        'diafaan_otp_db',
        'diafaan_otp_username',
        'diafaan_otp_password',
        'diafaan_otp_port',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'sms_service' => 'boolean',
    ];

    public function toArray()
	{
		return [
            'sms_service' => $this->sms_service,
            'is_default' => $this->is_default
        ];
	}
}
