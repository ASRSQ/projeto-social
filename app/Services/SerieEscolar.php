<?php

namespace App\Services;

use Carbon\CarbonImmutable;

class SerieEscolar
{
    public function consultar(RegistroEscolar $registro, PeriodoEscolar $periodo, CarbonImmutable $inicio, string $turma): array
    {
        $fim = $periodo->deslocar($inicio, 1)->subDay();
        $query = $registro->noIntervalo($inicio->toDateString(), $fim->toDateString());

        if ($turma !== '') {
            $registro->filtrarTurma($query, $turma);
        }

        $data = $registro->colunaData();
        // SUBSTR está disponível no MariaDB e no SQLite usado pelos testes.
        $grupo = $periodo === PeriodoEscolar::Ano ? "SUBSTR($data, 1, 7)" : "DATE($data)";
        $totais = $query->toBase()
            ->selectRaw("$grupo AS periodo, COUNT(*) AS total")
            ->groupByRaw($grupo)
            ->pluck('total', 'periodo');

        return array_map(
            fn (array $barra): array => $barra + ['total' => (int) ($totais[$barra['chave']] ?? 0)],
            $periodo->barras($inicio),
        );
    }
}
