<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Alunos\AlunoResource;
use App\Filament\Resources\Professors\ProfessorResource;
use App\Filament\Resources\Turmas\TurmaResource;
use App\Filament\Widgets\AutorizacoesChart;
use App\Filament\Widgets\OcorrenciasChart;
use App\Services\RegistroEscolar;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedHome;

    protected static string | \UnitEnum | null $navigationGroup = 'Principal';

    protected static ?string $title = 'Visão geral';

    protected string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [OcorrenciasChart::class, AutorizacoesChart::class];
    }

    public function indicadores(): array
    {
        $user = Auth::user();
        $hoje = now(config('app.timezone'))->toDateString();
        $indicadores = [];

        if (AlunoResource::canViewAny()) {
            $indicadores[] = ['Alunos ativos', 'heroicon-o-academic-cap', AlunoResource::getEloquentQuery()->where('concluinte', false)->count()];
        }

        if (ProfessorResource::canViewAny()) {
            $indicadores[] = ['Professores', 'heroicon-o-user-group', ProfessorResource::getEloquentQuery()->count()];
        }

        // O cadastro de turmas não possui um estado de inativação.
        if (TurmaResource::canViewAny()) {
            $indicadores[] = ['Turmas ativas', 'heroicon-o-rectangle-group', TurmaResource::getEloquentQuery()->count()];
        }

        foreach ([
            [RegistroEscolar::Ocorrencias, 'Ocorrências hoje', 'heroicon-o-clipboard-document-list'],
            [RegistroEscolar::Autorizacoes, 'Autorizações hoje', 'heroicon-o-arrow-right-start-on-rectangle'],
        ] as [$registro, $rotulo, $icone]) {
            if ($registro->visivelPara($user)) {
                $indicadores[] = [$rotulo, $icone, $registro->noIntervalo($hoje, $hoje)->count()];
            }
        }

        return $indicadores;
    }
}
