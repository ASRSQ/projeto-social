<?php

namespace App\Services;

use App\Filament\Resources\AutorizacoesEntrada\AutorizacaoEntradaResource;
use App\Filament\Resources\Ocorrencias\OcorrenciaResource;
use App\Models\Turma;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

enum RegistroEscolar
{
    case Ocorrencias;
    case Autorizacoes;

    public function visivelPara(User $user): bool
    {
        return match ($this) {
            self::Ocorrencias => ! $user->isSecretario() && OcorrenciaResource::canViewAny(),
            self::Autorizacoes => AutorizacaoEntradaResource::canViewAny(),
        };
    }

    public function consulta(): Builder
    {
        return match ($this) {
            self::Ocorrencias => OcorrenciaResource::getEloquentQuery(),
            self::Autorizacoes => AutorizacaoEntradaResource::getEloquentQuery()->withoutEagerLoads(),
        };
    }

    public function colunaData(): string
    {
        // data_ocorrencia preserva a data de registros legados.
        return match ($this) {
            self::Ocorrencias => 'COALESCE(data_ocorrido, data_ocorrencia)',
            self::Autorizacoes => 'data_autorizacao',
        };
    }

    public function noIntervalo(string $inicio, string $fim): Builder
    {
        $data = DB::raw($this->colunaData());
        $fimExclusivo = CarbonImmutable::parse($fim)->addDay()->toDateString();

        return $this->consulta()->where($data, '>=', $inicio)->where($data, '<', $fimExclusivo);
    }

    public function turmas(User $user): Builder
    {
        $turmas = Turma::query();

        return match (true) {
            $user->isAdmin(), $user->isSecretario() => $turmas,
            $user->isProfessorDt() => $user->turmasComoDiretor(),
            $user->isProfessor() => $turmas->where(fn (Builder $query) => $query
                ->whereHas('professores', fn (Builder $professores) => $professores->whereKey($user->professor_id))
                ->orWhereIn('id', $this->consulta()->select('turma_id'))),
            $user->isAluno() => $turmas->where(fn (Builder $query) => $query
                ->whereHas('alunos', fn (Builder $alunos) => $alunos->whereKey($user->aluno_id))
                ->when($this === self::Ocorrencias, fn (Builder $query) => $query
                    ->orWhereIn('id', $this->consulta()->select('turma_id')))),
            default => $turmas->whereRaw('1 = 0'),
        };
    }

    public function filtrarTurma(Builder $query, string $turma): Builder
    {
        return match ($this) {
            self::Ocorrencias => $query->where('turma_id', $turma),
            self::Autorizacoes => $query->whereHas('aluno', fn (Builder $alunos) => $alunos->where('turma_id', $turma)),
        };
    }
}
