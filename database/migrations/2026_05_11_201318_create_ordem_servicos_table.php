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
        Schema::create('ordem_servicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cliente_id')
                ->constrained('clientes');

            $table->foreignId('equipamento_id')
                ->constrained('equipamentos');

            $table->foreignId('tecnico_responsavel_id')
                ->nullable()
                ->constrained('users');

            $table->foreignId('criado_por')
                ->constrained('users');

            $table->string('status')->default('aberto');

            $table->enum('prioridade', [
                'baixa',
                'media',
                'alta',
                'urgente'
            ])->default('media');

            $table->text('descricao');

            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordem_servicos');
    }
};
