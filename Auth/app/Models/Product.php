<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Ye batata hai ke ye columns mass-assignable hain
    protected $fillable = [
        'category_id', 
        'name', 
        'description', 
        'price', 
        'wholesale_price', 
        'stock_quantity', 
        'image'
    ];

    // Product batayega ke wo kis category ka hai
   

    public function category() {
    return $this->belongsTo(Category::class);
}

    
}