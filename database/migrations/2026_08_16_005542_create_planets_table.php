<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('planets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_id')->nullable();
            $table->text('description');
            $table->string('type');
            $table->float('diameter_km')->nullable();
            $table->float('distance_from_sun_km')->nullable();
            $table->float('orbit_period_years')->nullable();
            $table->float('rotation_period_hours')->nullable();
            $table->float('temperature_celsius')->nullable();
            $table->integer('moons')->default(0);
            $table->string('color')->default('#ffffff');
            $table->float('orbit_radius')->default(100);
            $table->float('orbit_speed')->default(0.005);
            $table->float('size')->default(20);
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('planets');
    }
};