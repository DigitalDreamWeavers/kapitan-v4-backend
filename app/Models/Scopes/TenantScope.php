<?php

namespace App\Models\Scopes;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Builder;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (function_exists('tenant') && tenant()) {
            $table = $model->getTable();

            if (Schema::hasColumn($table, 'barangay_profile_id')) {
                $builder->where($table . '.barangay_profile_id', tenant('id'));
            } else {
                $builder->where($table . '.barangay_id', tenant('barangay_id'));
            }
        }
    }
}
