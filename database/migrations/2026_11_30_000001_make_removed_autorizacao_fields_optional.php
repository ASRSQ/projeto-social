<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasCompromisso = Schema::hasColumn('autorizacoes_entrada', 'compromisso');
        $hasHorarioSala = Schema::hasColumn('autorizacoes_entrada', 'entrar_em_sala');

        if (! $hasCompromisso && ! $hasHorarioSala) {
            return;
        }

        Schema::table('autorizacoes_entrada', function (Blueprint $table): void {
            // Mantém dados antigos, mas permite novas autorizações sem esses campos removidos.
            if (Schema::hasColumn('autorizacoes_entrada', 'compromisso')) {
                $table->text('compromisso')->nullable()->change();
            }

            if (Schema::hasColumn('autorizacoes_entrada', 'entrar_em_sala')) {
                $table->time('entrar_em_sala')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        $hasCompromisso = Schema::hasColumn('autorizacoes_entrada', 'compromisso');
        $hasHorarioSala = Schema::hasColumn('autorizacoes_entrada', 'entrar_em_sala');

        if (! $hasCompromisso && ! $hasHorarioSala) {
            return;
        }

        if ($hasCompromisso) {
            DB::table('autorizacoes_entrada')->whereNull('compromisso')->update(['compromisso' => '']);
        }

        if ($hasHorarioSala) {
            DB::table('autorizacoes_entrada')->whereNull('entrar_em_sala')->update(['entrar_em_sala' => '00:00:00']);
        }

        Schema::table('autorizacoes_entrada', function (Blueprint $table) use ($hasCompromisso, $hasHorarioSala): void {
            if ($hasCompromisso) {
                $table->text('compromisso')->nullable(false)->change();
            }

            if ($hasHorarioSala) {
                $table->time('entrar_em_sala')->nullable(false)->change();
            }
        });
    }
};
