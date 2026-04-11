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
        Schema::create('fornecedor', function (Blueprint $table) {
            $table->id('cd_fornecedor');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->foreignId('cd_endereco')->constrained('endereco', 'cd_endereco');
            $table->string('cd_cnpj_cpf', 14)->unique();
            $table->string('cd_telefone', 20);
            $table->string('nm_fornecedor', 150);
            $table->string('nm_email', 150);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fornecedor');
    }
};
