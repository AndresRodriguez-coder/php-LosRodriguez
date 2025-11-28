<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cultivos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('dias_siembra')->nullable();
            $table->integer('dias_cosecha')->nullable();
            $table->decimal('temp_min',5,2)->nullable();
            $table->decimal('temp_max',5,2)->nullable();
            $table->integer('humedad_min')->nullable();
            $table->integer('humedad_max')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cultivos');
    }
};
