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
        Schema::create('assinatura', function (Blueprint $table) {
            $table->id('cd_assinatura');
            $table->foreignId('cd_plano')->constrained('plano', 'cd_plano');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->enum('nm_status', ['ativa', 'cancelada', 'vencida']);
            $table->timestamp('dt_termino_teste')->useCurrent();
            $table->date('dt_renovacao')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assinatura');
    }
};
