<?php

namespace App\Services;

use Carbon\CarbonImmutable;

enum PeriodoEscolar: string
{
    case Semana = 'semana';
    case Mes = 'mes';
    case Ano = 'ano';

    public function inicio(CarbonImmutable $data): CarbonImmutable
    {
        return match ($this) {
            self::Semana => $data->startOfWeek(CarbonImmutable::SUNDAY),
            self::Mes => $data->startOfMonth(),
            self::Ano => $data->startOfYear(),
        };
    }

    public function deslocar(CarbonImmutable $inicio, int $passos): CarbonImmutable
    {
        return match ($this) {
            self::Semana => $inicio->addWeeks($passos),
            self::Mes => $inicio->addMonthsNoOverflow($passos),
            self::Ano => $inicio->addYearsNoOverflow($passos),
        };
    }

    public function intervalo(CarbonImmutable $inicio): string
    {
        return match ($this) {
            self::Semana => $inicio->format('d/m/Y').' a '.$inicio->addDays(6)->format('d/m/Y'),
            self::Mes => ucfirst($inicio->locale('pt_BR')->translatedFormat('F \d\e Y')),
            self::Ano => $inicio->format('Y'),
        };
    }

    public function barras(CarbonImmutable $inicio): array
    {
        $dias = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
        $meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $fim = $this->deslocar($inicio, 1);
        $barras = [];

        for ($data = $inicio; $data < $fim; $data = $this === self::Ano ? $data->addMonth() : $data->addDay()) {
            $barras[] = [
                'chave' => $data->format($this === self::Ano ? 'Y-m' : 'Y-m-d'),
                'rotulo' => match ($this) {
                    self::Semana => $dias[$data->dayOfWeek],
                    self::Mes => $data->format('d'),
                    self::Ano => $meses[$data->month - 1],
                },
                'data' => $this === self::Ano
                    ? ucfirst($data->locale('pt_BR')->translatedFormat('F \d\e Y'))
                    : $data->format('d/m/Y'),
            ];
        }

        return $barras;
    }
}
