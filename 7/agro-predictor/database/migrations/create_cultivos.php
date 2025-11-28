<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cultivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('lotes')->onDelete('cascade');
            $table->string('tipo');
            $table->string('variedad')->nullable();
            $table->date('fecha_siembra');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cultivos');
    }
};
