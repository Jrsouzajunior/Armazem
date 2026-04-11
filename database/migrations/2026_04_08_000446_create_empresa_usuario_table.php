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
        Schema::create('empresa_usuario', function (Blueprint $table) {
            $table->primary(['cd_empresa', 'cd_usuario']);
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->foreignId('cd_usuario')->constrained('usuario', 'cd_usuario');
            $table->enum('nm_cargo', ['proprietario', 'admin', 'operador'])->default('operador');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresa_usuario');
    }
};
