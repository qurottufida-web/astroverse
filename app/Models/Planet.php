<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_id', 'description', 'type', 'diameter_km',
        'distance_from_sun_km', 'orbit_period_years', 'rotation_period_hours',
        'temperature_celsius', 'moons', 'color', 'orbit_radius',
        'orbit_speed', 'size', 'image_url'
    ];
}