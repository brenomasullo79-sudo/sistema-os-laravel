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
        Schema::create('log_ordem_servicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ordem_servico_id')
                ->constrained('ordens_servico')
                ->onDelete('cascade');

            $table->foreignId('usuario_id')
                ->constrained('users');

            $table->text('acao');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_ordem_servicos');
    }
};
