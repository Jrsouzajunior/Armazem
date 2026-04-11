<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transferencia', function (Blueprint $table) {
            $table->id('cd_transferencia');
            $table->foreignId('cd_filial_origem')->constrained('filial', 'cd_filial');
            $table->foreignId('cd_filial_destino')->constrained('filial', 'cd_filial');
            $table->foreignId('cd_usuario')->constrained('usuarios', 'cd_usuario');
            $table->enum('nm_status', ['pendente', 'confirmada', 'cancelada'])->default('pendente');
            $table->timestamps()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transferencia');
    }
};
