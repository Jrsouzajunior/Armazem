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
        Schema::create('inventario_item', function (Blueprint $table) {
            $table->primary(['cd_inventario', 'cd_produto']);
            $table->foreignId('cd_inventario')->constrained('inventario', 'cd_inventario');
            $table->foreignId('cd_produto')->constrained('produto', 'cd_produto');
            $table->decimal('qt_esperada', 10, 3);
            $table->decimal('qt_contada', 10, 3);
            $table->decimal('qt_divergencia', 10, 3);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_item');
    }
};
