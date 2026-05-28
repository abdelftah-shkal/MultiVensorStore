<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Repositries\Contracts\CartRepositryIntrface;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(public CartRepositryIntrface $cart) {}

    public function index()
    {
        return inertia('Front/Cart/index', [
            'cart' => $this->cart->get(),
            'total' => $this->cart->total(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        $this->cart->add($product, $request->quantity);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {   
       
        return inertia('Front/Cart/index', [
            'cart' => $this->cart->get(),
            'total' => $this->cart->total(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $this->cart->update($cart->product, $request->quantity);
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();
        return back();
    }
}
