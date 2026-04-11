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
        Schema::create('categoria', function (Blueprint $table) {
            $table->id('cd_categoria');
            $table->foreignId('cd_empresa')->constrained('empresa', 'cd_empresa');
            $table->foreignId('cd_parent')->nullable()->constrained('categoria', 'cd_categoria')->onDelete('cascade');
            $table->string('nm_categoria', 80);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categoria');
    }
};
