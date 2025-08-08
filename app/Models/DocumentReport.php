<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;

class DocumentReport extends Model
{
    use HasTenantScope;
    protected $guarded = [];
}
