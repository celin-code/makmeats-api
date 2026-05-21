<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $fillable = [
        'code',
        'dispatch_date',
        'vehicle',
        'driver',
        'status',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class)
            ->withTimestamps();
    }

    public function route()
    {
        return $this->hasOne(Route::class);
    }
}