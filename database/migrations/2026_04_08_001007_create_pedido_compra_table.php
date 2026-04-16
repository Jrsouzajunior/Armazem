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
        Schema::create('pedido_compra', function (Blueprint $table) {
            $table->id('cd_pedido_compra');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->foreignId('cd_fornecedor')->constrained('fornecedor', 'cd_fornecedor');
            $table->foreignId('cd_filial')->constrained('filial', 'cd_filial');
            $table->foreignId('cd_usuario')->constrained('usuario', 'cd_usuario');
            $table->enum('nm_status', ['rascunho', 'enviado', 'recebido', 'cancelado']);
            $table->decimal('vl_total', 10, 2);
            $table->date('dt_previsao_entrega')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_compra');
    }
};
