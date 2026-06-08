<?php

namespace App\Listeners;

use App\Repositries\Contracts\CartRepositryIntrface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Facades\Cart;
class EmptyCart
{
    /**
     * Create the event listener.
     */
    public function __construct(public CartRepositryIntrface $cart)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        Cart::empty();
        
    }
}
