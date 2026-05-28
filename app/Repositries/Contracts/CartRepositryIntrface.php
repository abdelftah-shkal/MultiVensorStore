<?php

namespace App\Repositries\Contracts;

use App\Models\Product;
use Illuminate\Support\Collection;

interface CartRepositryIntrface
{
    public function get() : Collection;   
    public function add(Product $product ,  $quantity = 1);
    public function update(Product $product ,  $quantity = 1);
    public function delete(Product $product);

    public function empty();
    public function total();


}