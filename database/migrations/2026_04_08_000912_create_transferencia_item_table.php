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
        Schema::create('transferencia_item', function (Blueprint $table) {
            $table->foreignId('cd_transferencia')->constrained('transferencia', 'cd_transferencia');
            $table->foreignId('cd_produto')->constrained('produto', 'cd_produto');
            $table->decimal('qt_transferencia_item', 10, 3);
            $table->primary(['cd_transferencia', 'cd_produto']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transferencia_item');
    }
};
