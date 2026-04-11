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
        Schema::create('estoque_minimo', function (Blueprint $table) {
            $table->id('cd_estoque_minimo');
            $table->foreignId('cd_produto')->constrained('produto', 'cd_produto');
            $table->foreignId('cd_filial')->constrained('filial', 'cd_filial');
            $table->decimal('qt_minima', 10, 3);
            $table->decimal('qt_reposicao', 10, 3);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoque_minimo');
    }
};
