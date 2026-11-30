<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutorizacaoEntrada extends Model
{
    protected $table = 'autorizacoes_entrada';

    protected $fillable = [
        'aluno_id',
        'criado_por',
        'hora_chegada',
        'motivo_atraso',
        'data_autorizacao',
    ];

    protected function casts(): array
    {
        return ['data_autorizacao' => 'date'];
    }

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    public function scopeVisivelPara(Builder $query, User $user): Builder
    {
        if ($user->isAdmin() || $user->isSecretario()) {
            return $query;
        }

        if ($user->isProfessorDt()) {
            return $query->whereHas('aluno', fn (Builder $alunos) => $alunos
                ->whereIn('turma_id', $user->turmasComoDiretor()->select('id')));
        }

        if ($user->isAluno()) {
            return $query->where('aluno_id', $user->aluno_id);
        }

        return $query->whereRaw('1 = 0');
    }

    public function podeSerVistaPor(User $user): bool
    {
        return static::query()
            ->visivelPara($user)
            ->whereKey($this->getKey())
            ->exists();
    }
}
