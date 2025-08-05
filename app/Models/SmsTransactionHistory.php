<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;

class SmsTransactionHistory extends Model
{
    use HasTenantScope;
    //

    protected $guarded = [];

    public function barangay()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_id', 'barangay_id');
    }
}
