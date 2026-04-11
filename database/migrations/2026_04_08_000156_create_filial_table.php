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
        Schema::create('filial', function (Blueprint $table) {
            $table->id('cd_filial');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->foreignId('cd_endereco')->nullable()->constrained('endereco', 'cd_endereco');
            $table->char('cd_cnpj', 14)->unique();
            $table->string('nm_filial', 100);
            $table->boolean('ic_ativo')->default(true);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filial');
    }
};
