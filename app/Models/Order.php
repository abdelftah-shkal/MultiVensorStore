<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'store_id',
        'number',
        'status',
        'payment_method',
        'payment_status',
        'total',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)
        ->withDefault([
            'name'=> 'Guest',
        ]);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'item_order')
            ->using(ItemOrder::class)
            ->withPivot('product_name','price','quantity', 'options');
    }

    public function adresses()
    {
        return $this->hasMany(OrderAdress::class);
    }

    public function billingAddress()
    {
        return $this->hasOne(OrderAdress::class)->where('type','billing');
    }
    public function shippingAddress()
    {
        return $this->hasOne(OrderAdress::class)->where('type','shipping');
    }   

    public static function booted()
    {
        static::creating(function ($order) {
            $order->number =Order::getNextNumber();
        });
    }

    public static function getNextNumber()
    {
        $year=Carbon::now()->year;
        $number=Order::whereYear('created_at',$year)->max('number');
        if ($number) {
            return $number+1;
        }
        return $year . '0001';
    }
}
