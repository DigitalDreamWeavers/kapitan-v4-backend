<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\BarangayProfile;

class CheckIfTenantIsActivated
{
    public function handle(Request $request, Closure $next)
    {
        $barangayProfileCode = $request->route('tenant');

        $tenant = BarangayProfile::where('code', $barangayProfileCode)->first();

        if (!$tenant) {
            abort(404, 'Tenant not found.');
        }

        if (!$tenant->is_activated) {
            abort(403, 'This tenant is currently deactivated.');
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}

