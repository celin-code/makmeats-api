<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'tax_id',
        'phone',
        'email',
        'address',
        'city',
        'latitude',
        'longitude',
        'status',
    ];
    
    public function orders()
    {
            return $this->hasMany(Order::class);
    }
}