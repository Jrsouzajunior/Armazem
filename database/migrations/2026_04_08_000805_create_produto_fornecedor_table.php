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
        Schema::create('produto_fornecedor', function (Blueprint $table) {
            $table->primary(['cd_produto', 'cd_fornecedor']);
            $table->foreignId('cd_produto')->constrained('produtos', 'cd_produto');
            $table->foreignId('cd_fornecedor')->constrained('fornecedor', 'cd_fornecedor');
            $table->string('cd_codigo_ref', 50);
            $table->decimal('vl_preco_custo', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produto_fornecedor');
    }
};
