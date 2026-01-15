<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'price', 
        'category_id', // Menggunakan relasi ID
        'stock',       
        'img', 
        'description'  
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}