<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    protected $fillable = ['name', 'slug'];

    // Category batayegi ke uske paas kitne products hain
    public function products() 
    {
        return $this->hasMany(Product::class);
    }
}