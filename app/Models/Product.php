<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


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
    'approval_status',
    'image',
];

    public function carts(): HasMany
    {
    return $this->hasMany(Cart::class);
    }

    // Product belongs to one seller
    function seller(){
        return $this->belongsTo(SellerProfile::class,'seller_id');
    }

    // Product belongs to one category
    function category(){
         return $this->belongsTo(Category::class, 'category_id');

}

// Product has many reviews
public function reviews()
{
    return $this->hasMany(Review::class);
}

public function averageRating()
{
    return round($this->reviews()->avg('rating') ?? 0, 1);
}

public function reviewCount()
{
    return $this->reviews()->count();
}

// Product has many wishlist entries
public function wishlists()
{
    return $this->hasMany(Wishlist::class);
}

}
