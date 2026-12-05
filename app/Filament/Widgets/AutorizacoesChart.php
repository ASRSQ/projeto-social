<?php

namespace App\Filament\Widgets;

use App\Services\RegistroEscolar;

class AutorizacoesChart extends RegistrosEscolaresChart
{
    protected static RegistroEscolar $registro = RegistroEscolar::Autorizacoes;

    protected ?string $heading = 'Autorizações de entrada';

    protected string $barColor = '#0F766E';
}
