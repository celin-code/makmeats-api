<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'dispatch_id',
    ];

    public function dispatch()
    {
        return $this->belongsTo(Dispatch::class);
    }

    public function stops()
    {
        return $this->hasMany(RouteStop::class);
    }
}