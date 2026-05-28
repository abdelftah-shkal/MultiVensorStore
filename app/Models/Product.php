<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\StoreScope;
use App\Models\Store;
use App\Models\Catgory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Facades\Currency;
class Product extends Model
{
    use HasFactory;
    protected $appends = ['image_url'];
    protected $fillable = [
        'name',
        'slug',
        'price',
        'stock',
        'image',
        'category_id',
        'store_id',
    ];

    protected static function booted()
    {
        static::addGlobalScope(StoreScope::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Catgory::class);
    }
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
    public function tags()
    {
        return $this->belongsToMany(
            Tag::class,
            'product_tag',
            'product_id',
            'tag_id',
            'id',
            'id'
        );
    }
    public function ScopeActive($query)
    {
        return $query->where('status', 'active');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {

                $image = $attributes['image'] ?? null;

                if (!$image) {
                    return asset('images/default-product.png');
                }

                if (Str::startsWith($image, ['http://', 'https://'])) {
                    return $image;
                }

                return Storage::url($image);
            }
        );
    }
    protected function priceCurrency(): Attribute
    {
        return Attribute::make(
            get: fn($value) => Currency::format($value)
        );
    }
    protected function comparePriceCurrency(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return Currency::format($value);
            }
        );
    }
}
