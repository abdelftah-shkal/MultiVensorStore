<?php

namespace App\Repositries\Cart;

use App\Models\Cart;
use App\Repositries\Contracts\CartRepositryIntrface;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
class CartModelRepositry implements CartRepositryIntrface
{
    protected $items = [];



    public function __construct()
    {
        $this->items = collect();
    }

    public function get(): Collection
    {
        if (!$this->items->count()) {
            $this->items = Cart::with('product:id,name,slug,price,image,store_id')->get();
        }

        return $this->items;
    }

    public function add(Product $product, $quantity = 1)
    {

        $item = Cart::where('product_id', $product->id)->first();

        if (!$item) {
            $item = Cart::create([
                "product_id" => $product->id,
                "quantity" => $quantity,
            ]);

            $this->get()->push($item);
            return $item;
        }

        $this->get()->find($item->id)->update([
            "quantity" => $item->quantity + $quantity,
        ]);
        return $item->increment('quantity', $quantity);
    }

    public function update(Product $product, $quantity = 1)
    {

        $item = Cart::where('product_id', $product->id)->first();
        if (!$item) {
            return $this->add($product, $quantity);
        }
        $this->get()->find($item->id)->update([
            "quantity" => $item->quantity + $quantity,
        ]);

        return $item->update([
            "quantity" => $quantity,
        ]);
    }

    public function delete(Product $product)
    {
        $item = Cart::where('product_id', $product->id)->first();
        if (!$item) {
            return false;
        }
        return $item->delete();
    }

    public function empty()
    {
        return Cart::query()->delete();
    }

    public function total()
    {
        // return Cart::join('products', 'products.id', '=', 'carts.product_id')
        //     ->selectRaw('SUM(products.price * carts.quantity) as total')
        //     ->value('total');
        // return $this->get()->first()->product->price;

        return $this->get()->sum(function($item) {
            
            return $item->product->price * $item->quantity;

        });

        

    }


}

