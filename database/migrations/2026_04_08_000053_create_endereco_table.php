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
        Schema::create('endereco', function (Blueprint $table) {
            $table->id('cd_endereco');
            $table->string('nm_logradouro', 150);
            $table->string('cd_numero', 10)->nullable();
            $table->string('nm_bairro', 80);
            $table->string('nm_cidade', 80);
            $table->char('sg_estado', 2);
            $table->char('cd_cep', 8);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endereco');
    }
};
