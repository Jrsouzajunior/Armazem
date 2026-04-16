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
        Schema::create('filial_usuario', function (Blueprint $table) {
            $table->foreignId('cd_filial')->constrained('filial', 'cd_filial');
            $table->foreignId('cd_usuario')->constrained('usuario', 'cd_usuario');
            $table->primary(['cd_filial', 'cd_usuario']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filial_usuario');
    }
};
