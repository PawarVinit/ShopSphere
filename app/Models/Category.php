<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // One category has many products
    function products()
    {
        return $this->hasMany(Product::class);
    }
}