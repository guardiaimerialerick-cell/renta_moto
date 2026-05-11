<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motorcycle extends Model
{
    protected $fillable = ['brand', 'model', 'license_plate', 'price_per_day', 'is_available'];
}
