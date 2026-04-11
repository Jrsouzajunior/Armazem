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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id('cd_produto');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->foreignId('cd_categoria')->constrained('categoria', 'cd_categoria');
            $table->foreignId('cd_unidade_medida')->constrained('unidade_medida', 'cd_unidade_medida');
            $table->string('cd_sku', 50)->unique();
            $table->string('cd_codigo_barras', 50)->nullable();
            $table->string('nm_produto', 150);
            $table->decimal('vl_preco_custo', 10, 2);
            $table->decimal('vl_preco_venda', 10, 2);
            $table->boolean('ic_ativo')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
