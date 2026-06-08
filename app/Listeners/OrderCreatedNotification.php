<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class OrderCreatedNotification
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
    public function handle(object $event): void
    {
        // dd('here');
        $order = $event->order;
        $user = $order->store->user;

        if ($user) {
            $user->notify(new \App\Notifications\orderCreatedNotification($order));
        }
    }
}
