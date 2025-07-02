<?php

namespace App;

use App\Models\Scopes\TenantScope;


trait HasTenantScope
{
    protected static function bootHasTenantScope()
    {
        static::addGlobalScope(new TenantScope);
    }
}
