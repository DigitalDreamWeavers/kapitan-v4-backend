<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionChecker
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $neededPermission): Response
    {
        // Get the authenticated user
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        // Check if the user has the required permission
        $hasPermission = $user->permissions()
            ->where('name', $neededPermission)
            ->when(tenant('id'), function ($query) {
                return $query->where('barangay_profile_id', tenant('id'));
            })->exists();
        if (!$hasPermission) {
            return response()->json(['title' => 'Forbidden', 'message' => 'User does not have the permission to proceed '], 403);
        }

        return $next($request);
    }
}
