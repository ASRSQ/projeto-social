<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autorizacoes_entrada', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('criado_por')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->time('hora_chegada');
            $table->text('motivo_atraso');
            $table->date('data_autorizacao');
            $table->timestamps();

            $table->index(['aluno_id', 'data_autorizacao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autorizacoes_entrada');
    }
};
