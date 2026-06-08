<?php

namespace App\Listeners;

use App\Models\Product;
use App\Facades\Cart;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use DB;
class DeductProductQuantity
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
        foreach(Cart::get() as $item) 
        {
            Product::where("id", $item->product_id)->update(["quantity"=> DB::raw("quantity - {$item->quantity}")]);
        }
    }
}
