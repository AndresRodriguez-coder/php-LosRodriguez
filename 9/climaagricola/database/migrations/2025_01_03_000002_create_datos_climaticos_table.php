<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('datos_climaticos', function (Blueprint $table) {
            $table->id();
            $table->string('ciudad')->nullable();
            $table->decimal('latitud', 10, 8)->nullable();
            $table->decimal('longitud', 11, 8)->nullable();
            $table->decimal('temperatura',5,2)->nullable();
            $table->integer('humedad')->nullable();
            $table->decimal('velocidad_viento',5,2)->nullable();
            $table->integer('prob_lluvia')->nullable();
            $table->string('condicion')->nullable();
            $table->date('fecha')->nullable();
            $table->string('fuente')->default('OpenWeather');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('datos_climaticos');
    }
};
