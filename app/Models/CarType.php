<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarType extends Model
{
    //
    protected $fillable = [
        'name', 'base_fare', 'per_km_rate', 'per_minute_rate',
    ];
}
