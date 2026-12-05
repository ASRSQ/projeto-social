<?php

namespace Tests\Unit;

use App\Models\Ocorrencia;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class OcorrenciaSituacaoTest extends TestCase
{
    #[DataProvider('situacoes')]
    public function test_situacao_do_dt_considera_campos_em_branco_e_grau_valido(array $attributes, string $expected): void
    {
        $ocorrencia = new Ocorrencia($attributes);

        $this->assertSame($expected, $ocorrencia->situacaoDt());
        $this->assertSame($expected === 'Preenchida', $ocorrencia->classificada());
    }

    public static function situacoes(): array
    {
        return [
            'completa' => [['encaminhamento_diretor' => 'Acompanhar o aluno', 'gravidade' => 'leve'], 'Preenchida'],
            'direcionamento vazio' => [['encaminhamento_diretor' => '   ', 'gravidade' => 'grave'], 'Pendente'],
            'direcionamento nulo' => [['encaminhamento_diretor' => null, 'gravidade' => 'media'], 'Pendente'],
            'grau nulo' => [['encaminhamento_diretor' => 'Registro válido', 'gravidade' => null], 'Pendente'],
            'grau inválido' => [['encaminhamento_diretor' => 'Registro válido', 'gravidade' => ''], 'Pendente'],
            'demais graus legítimos' => [['encaminhamento_diretor' => 'Análise', 'gravidade' => 'gravissima'], 'Preenchida'],
        ];
    }
}
