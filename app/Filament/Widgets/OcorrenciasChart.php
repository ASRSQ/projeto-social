<?php

namespace App\Filament\Widgets;

use App\Services\RegistroEscolar;

class OcorrenciasChart extends RegistrosEscolaresChart
{
    protected static RegistroEscolar $registro = RegistroEscolar::Ocorrencias;

    protected ?string $heading = 'Ocorrências escolares';

    protected string $barColor = '#2563EB';
}
