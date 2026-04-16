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
        Schema::create('fatura', function (Blueprint $table) {
            $table->id('cd_fatura');
            $table->foreignId('cd_assinatura')->constrained('assinatura', 'cd_assinatura');
            $table->string('cd_gateway', 100)->nullable();
            $table->decimal('vl_valor', 10, 2);
            $table->enum('nm_status', ['paga', 'pendente', 'falha']);
            $table->date('dt_vencimento');
            $table->timestamp('dt_pago_em')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fatura');
    }
};
