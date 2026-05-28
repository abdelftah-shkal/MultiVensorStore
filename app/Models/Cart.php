<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class Cart extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'cookie_id',
        'user_id',
        'product_id',
        'quantity',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        static::creating(function ($cart) {
            if (!$cart->id) {
                $cart->id = Str::uuid();
            }

            if (!$cart->cookie_id) {
                $cart->cookie_id = self::getCookie();
            }
        });

        static::addGlobalScope('cookie_id', function ($query) {
            $query->where('cookie_id', self::getCookie());
        });
    }

    public static function getCookie()
    {
        $cookieId = Cookie::get('cart_id');

        if (!$cookieId) {
            $cookieId = (string) Str::uuid();
            Cookie::queue('cart_id', $cookieId, 30 * 24 * 60);
        }

        return $cookieId;
    }

    protected function totalPrice(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->product->price * $this->quantity
        );
    }
}
