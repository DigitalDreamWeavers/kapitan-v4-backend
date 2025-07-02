<?php

namespace App\Http\Middleware;

use App\Models\BarangayCaseSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBarangaySettingsExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $barnagayCaseSettings = BarangayCaseSetting::first();

        if(!$barnagayCaseSettings){
            BarangayCaseSetting::create([
                'barangay_profile_id' => tenant('id'),
            ]);
        }

        return $next($request);
    }
}
