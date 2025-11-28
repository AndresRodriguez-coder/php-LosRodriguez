<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('alertas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->string('tipo'); // helada, lluvia, sequia
            $table->string('titulo');
            $table->text('mensaje');
            $table->enum('severidad',['baja','media','alta','critica'])->default('media');
            $table->boolean('enviada')->default(false);
            $table->timestamp('fecha_evento')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('alertas');
    }
};
