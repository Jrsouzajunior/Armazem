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
        Schema::create('registro_auditoria', function (Blueprint $table) {
            $table->id('cd_registro_auditoria');
            $table->foreignId('cd_usuario')->constrained('usuario', 'cd_usuario');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->unsignedBigInteger('cd_registro');
            $table->ipAddress('cd_ip');
            $table->string('nm_acao', 100);
            $table->string('nm_tabela', 100);
            $table->json('vl_antigo')->nullable();
            $table->json('vl_novo')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registro_auditoria');
    }
};
