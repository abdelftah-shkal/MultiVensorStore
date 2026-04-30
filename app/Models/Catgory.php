<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Product;
class Catgory extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'name',
        'parent_id',
        'image',
        'description',
        'status',
        'slug',
    ];


    public static function rules($id = null)
    {
       return [
        'name' => "required|min:3|string|max:255|unique:catgories,name,$id",
        'parent_id' => 'nullable|exists:catgories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'description' => 'nullable|string',
        'status' => 'required|in:active,inactive',
        'slug' => "required|string|max:255|unique:catgories,slug,$id",
       ];
    } 

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
