<?php

namespace App\Http\Controllers\store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Facades\Cart;
use App\Repositries\Contracts\CartRepositryIntrface;
use Symfony\Component\Intl\Countries;
use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\ItemOrder;
use App\Events\OrderCreated;

class checkoutController extends Controller
{

    public function create(CartRepositryIntrface $cart)
    {

        if($cart->get()->count() == 0) {
            return redirect()->route('home')->with('error', 'Cart is empty');
        }
        return Inertia('Front/Checkout/checkout',[
            'items'=> $cart->get(),
            'total'=> $cart->total(),
            'countries'=> Countries::getNames('en')     
        ]);
    }

    public function store(Request $request , CartRepositryIntrface $cart)
    {
         $request->validate([
                            'payment_method'=>'required|in:cash,card',
                            'addr.shipping'=>'required',
                            'addr.billing'=>'required',
                            ]);

        $items=$cart->get()->groupBy('product.store_id')->all();
        DB::beginTransaction();
        try{    
            
           foreach($items as $store_id => $store_items){
                if (!$store_id) {
                    continue;
                }
            
            $order_total = $store_items->sum(function($item) {
                return $item->product->price * $item->quantity;
            });

            $order =Order::create([
                'user_id'=> Auth::id(),
                'store_id'=> $store_id,
                'payment_method'=>$request->post('payment_method'),
                'payment_status'=>'pending',
                'total'=>$order_total,
            ]);
            

            foreach($store_items as $item)
            {
                ItemOrder::create([
                    'order_id'=> $order->id,
                    'product_id'=> $item->product_id,
                    'quantity'=> $item->quantity,
                    'price'=> $item->product->price,
                    'product_name'=>$item->product->name,
                    'options'=> null,
                ]);
            }

            foreach($request->post('addr') as $type => $address)
            {
                $address["type"] = $type;
                $order->adresses()->create($address);
            }

            event(new OrderCreated($order));
        }
            DB::commit();
            return redirect()->route('home')->with('success', 'Order created successfully');
    }catch(Throwable $e)
        {
            DB::rollBack();
            return redirect()->route('home')->with('error', $e->getMessage());
        }
    }
}
