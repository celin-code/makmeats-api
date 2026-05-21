<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'warehouse',
        'category_id',
        'name',
        'price',
        'unit',
        'stock',
        'status',        
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class)
            ->withPivot('quantity', 'price', 'subtotal')
            ->withTimestamps();
    }


}