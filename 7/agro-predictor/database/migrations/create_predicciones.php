<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('predicciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cultivo_id')->constrained('cultivos')->onDelete('cascade');
            $table->json('datos_entrada');
            $table->float('resultado');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('predicciones');
    }
};
