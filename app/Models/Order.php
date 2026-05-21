<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_date',
        'estimated_delivery_date',
        'total',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity', 'price', 'subtotal')
            ->withTimestamps();
    }

    public function dispatches()
    {
         return $this->belongsToMany(Dispatch::class)
            ->withTimestamps();
    }
    public function routeStops()
    {
         return $this->hasMany(RouteStop::class);
    }


}   