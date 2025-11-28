<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sensores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('lotes')->onDelete('cascade');
            $table->string('tipo');
            $table->float('valor');
            $table->timestamp('fecha_registro')->useCurrent();
        });
    }

    public function down(): void {
        Schema::dropIfExists('sensores');
    }
};
