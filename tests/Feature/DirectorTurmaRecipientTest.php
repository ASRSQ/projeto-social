<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectorTurmaRecipientTest extends TestCase
{
    use RefreshDatabase;

    public function test_turma_resolve_apenas_o_usuario_dt_do_professor_responsavel(): void
    {
        $responsavel = Professor::query()->create(['nome' => 'DT Responsável']);
        $outroProfessor = Professor::query()->create(['nome' => 'Outro professor']);
        $turma = Turma::query()->create(['curso' => 'Informática', 'serie' => 1, 'diretor_turma_id' => $responsavel->id]);

        $dt = User::query()->create(['name' => 'DT', 'email' => 'dt@example.test', 'password' => 'password', 'role' => 'professor_dt', 'professor_id' => $responsavel->id]);
        User::query()->create(['name' => 'Outro DT', 'email' => 'outro@example.test', 'password' => 'password', 'role' => 'professor_dt', 'professor_id' => $outroProfessor->id]);

        $this->assertSame($dt->id, $turma->usuarioDiretorTurma->id);
    }

    public function test_turma_sem_dt_nao_tem_destinatario(): void
    {
        $turma = Turma::query()->create(['curso' => 'Informática', 'serie' => 1]);

        $this->assertNull($turma->usuarioDiretorTurma);
    }
}
