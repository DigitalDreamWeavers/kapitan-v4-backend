<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsTransactionHistory extends Model
{
    //

    protected $guarded = [];

    public function barangay()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_id', 'barangay_id');
    }
}
