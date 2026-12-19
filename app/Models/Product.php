<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model{

protected $fillable = [
    'seller_id',
    'category_id',
    'name',
    'slug',
    'description',
    'price',
    'stock',
    'status',
    'image',
];

    // Product belongs to one seller
    function seller(){
        return $this->belongsTo(SellerProfile::class,'seller_id');
    }

    // Product belongs to one category
    function category(){
         return $this->belongsTo(Category::class, 'category_id');
}

}
