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
        Schema::create('plano', function (Blueprint $table) {
            $table->id('cd_plano');
            $table->enum('nm_plano', ['essencial', 'profissional', 'coorporativo']);
            $table->decimal('vl_preco_mensal', 10, 2);
            $table->integer('qt_max_filiais');
            $table->integer('qt_max_produtos');
            $table->integer('qt_max_usuarios');
            $table->boolean('ic_ativo')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plano');
    }
};
