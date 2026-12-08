<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'model_type',
        'transmission',
        'price',
        'battery_range',
        'description',
        'image',
    ];
}
