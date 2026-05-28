<?php
namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Repositries\Contracts\CartRepositryIntrface;
class Cart extends Facade
{
    protected static function getFacadeAccessor()
    {
        return CartRepositryIntrface::class;
    }

}