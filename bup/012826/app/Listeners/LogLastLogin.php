<?php

namespace App\Listeners;

use App\Events\LastLogin;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Browser;

class LogLastLogin
{
    /**
     * Create the event listener.
     *
     * @return void
     */

    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  LastLogin  $event
     * @return void
     */
    public function handle($event)
    {
        $event->user->update([
            'last_login_at' => \Carbon\Carbon::now() ,
            'last_login_aat' => $event->user->last_login_at,
            'last_login_ip' => request()->getClientIp() ,
            'browser_type'  => Browser::browserName() . ' on ' . Browser::deviceType()
        ]);
    }
}
