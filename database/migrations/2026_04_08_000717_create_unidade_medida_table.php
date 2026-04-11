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
        Schema::create('unidade_medida', function (Blueprint $table) {
            $table->id('cd_unidade_medida');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->string('sg_medida', 10);
            $table->string('ds_descricao', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unidade_medida');
    }
};
