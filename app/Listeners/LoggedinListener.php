<?php

namespace App\Listeners;

use App\Models\DeleteUser;
use Illuminate\Auth\Events\Login;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class LoggedinListener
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
    public function handle(Login $event): void
    {
        $record = DeleteUser::where("user_id",auth()->user()->id)->first();
        if($record){
            $record->delete();
        }

    }
}
