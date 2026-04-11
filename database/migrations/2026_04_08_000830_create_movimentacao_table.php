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
        Schema::create('movimentacao', function (Blueprint $table) {
            $table->id('cd_movimentacao');
            $table->foreignId('cd_produto')->constrained('produto', 'cd_produto');
            $table->foreignId('cd_filial')->constrained('filial', 'cd_filial');
            $table->foreignId('cd_usuario')->constrained('usuarios', 'cd_usuario');
            $table->bigInteger('cd_referencia_id');
            $table->string('nm_referencia_tipo', 100);
            $table->enum('nm_tipo', ['entrada', 'saida', 'ajuste_positivo', 'ajuste_negativo', 'transferencia_saida', 'transferencia_entrada']);
            $table->decimal('qt_movimentacao', 10, 3);
            $table->decimal('vl_custo_unitario', 10, 2);
            $table->text('ds_observacao');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacao');
    }
};
