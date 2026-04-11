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
        Schema::create('inventario', function (Blueprint $table) {
            $table->id('cd_inventario');
            $table->foreignId('cd_filial')->constrained('filial', 'cd_filial');
            $table->foreignId('cd_usuario')->constrained('usuarios', 'cd_usuario');
            $table->enum('nm_status', ['aberto', 'fechado'])->default('aberto');
            $table->timestamp('dt_iniciado_em')->useCurrent();
            $table->timestamp('dt_fechado_em')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario');
    }
};
