<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerProfile extends Model
{

    protected $fillable = [
    'user_id',
    'store_name',
    'phone',
    'description',
    'approval_status',
    'monthly_revenue_target',
];
    
     // Seller profile belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Seller profile has many products
    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }
}
