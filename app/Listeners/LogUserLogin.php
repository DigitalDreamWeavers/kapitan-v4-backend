<?php

namespace App\Listeners;

use App\Models\Activity;
use App\Models\BarangayProfile;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogUserLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event)
    {
        $user = $event->user instanceof \App\Models\User ? $event->user : new \App\Models\User;

        Activity::create([
            'module_type' => BarangayProfile::class,
            'module_id' => optional($user->profile->barangayProfile)->id,
            'description' => 'User logged in',
            'department_id' => optional($user->profile->barangayProfile)->barangay_id,
            'action' => 1,
            'data' => ['event' => 'User logged in'],
            'created_by' => $user->id,
        ]);

        Log::channel('login_logs')->info('User logged in', [
            'user_id' => $user->id,
            'ip' => request()->ip(),
        ]);
    }
}
