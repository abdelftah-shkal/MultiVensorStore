<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\StoreScope;
use App\Models\Store;
use App\Models\Catgory;
class Product extends Model
{
    use HasFactory;
    
    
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
}
