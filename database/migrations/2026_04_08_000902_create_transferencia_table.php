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
            $table->foreignId('cd_usuario')->constrained('usuario', 'cd_usuario');
            $table->enum('nm_status', ['pendente', 'confirmada', 'cancelada'])->default('pendente');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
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
