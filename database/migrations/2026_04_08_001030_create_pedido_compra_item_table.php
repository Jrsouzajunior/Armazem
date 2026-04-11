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
        Schema::create('pedido_compra_item', function (Blueprint $table) {
            $table->primary(['cd_pedido_compra', 'cd_produto']);
            $table->foreignId('cd_pedido_compra')->constrained('pedido_compra', 'cd_pedido_compra');
            $table->foreignId('cd_produto')->constrained('produto', 'cd_produto');
            $table->decimal('vl_preco_unitario', 10, 2);
            $table->decimal('qt_pedido_compra_item', 10, 3);
            $table->decimal('qt_recebida', 10, 3)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_compra_item');
    }
};
