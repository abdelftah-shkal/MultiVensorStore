<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Symfony\Component\Intl\Countries;

class OrderAdress extends Model
{
    protected $fillable = [
        'order_id',
        'type',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
    ];

    public $timestamps=false;

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function FullName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->first_name . ' ' . $this->last_name,
        );
    }
    protected function CountryNmae():Attribute
    {
        return Attribute::make(
            get: fn () => Countries::getName($this->country),
        );
    }   


}
