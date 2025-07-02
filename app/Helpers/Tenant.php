<?php

if (!function_exists('tenant')) {
    function tenant($key = null)
    {
        if (!app()->bound('currentTenant')) {
            return null;
        }

        $tenant = app()->make('currentTenant');

        return $key ? ($tenant[$key] ?? null) : $tenant;
    }
}
