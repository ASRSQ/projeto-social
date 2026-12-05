<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Services\PeriodoEscolar;
use App\Services\RegistroEscolar;
use App\Services\SerieEscolar;
use Carbon\CarbonImmutable;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;

abstract class RegistrosEscolaresChart extends ChartWidget
{
    protected string $view = 'filament.widgets.registros-escolares-chart';

    protected static bool $isLazy = false;

    protected static RegistroEscolar $registro;

    protected string $barColor;

    public mixed $periodo = 'semana';

    public mixed $turma = '';

    #[Locked]
    public int $deslocamento = 0;

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user instanceof User && static::$registro->visivelPara($user);
    }

    public function updatedPeriodo(): void
    {
        $this->resetValidation('periodo');

        if (! is_string($this->periodo) || ! PeriodoEscolar::tryFrom($this->periodo)) {
            $this->periodo = PeriodoEscolar::Semana->value;
            $this->addError('periodo', 'Selecione Semana, Mês ou Ano.');
        }

        $this->deslocamento = 0;
    }

    public function updatedTurma(): void
    {
        $this->resetValidation('turma');
        $this->validarTurma();
    }

    protected function validarTurma(): void
    {
        if (! is_string($this->turma) || ($this->turma !== '' && ! array_key_exists($this->turma, $this->turmas))) {
            $this->turma = '';
            $this->addError('turma', 'Selecione uma turma disponível.');
        }
    }

    public function anterior(): void
    {
        if ($this->podeVoltar()) {
            $this->deslocamento--;
        }
    }

    public function seguinte(): void
    {
        $this->deslocamento = min(0, $this->deslocamento + 1);
    }

    protected function tipoPeriodo(): PeriodoEscolar
    {
        return PeriodoEscolar::from($this->periodo);
    }

    protected function inicio(): CarbonImmutable
    {
        $periodo = $this->tipoPeriodo();

        return $periodo->deslocar(
            $periodo->inicio(CarbonImmutable::today(config('app.timezone'))),
            $this->deslocamento,
        );
    }

    public function intervalo(): string
    {
        return $this->tipoPeriodo()->intervalo($this->inicio());
    }

    public function podeVoltar(): bool
    {
        return $this->inicio()->year > 1000;
    }

    #[Computed]
    public function turmas(): array
    {
        abort_unless(static::canView(), 403);

        return static::$registro->turmas(Auth::user())
            ->orderBy('serie')->orderBy('curso')->orderBy('id')
            ->get(['id', 'curso', 'serie'])
            ->mapWithKeys(fn ($turma) => [$turma->id => "{$turma->serie} · {$turma->curso}"])
            ->all();
    }

    #[Computed]
    public function barras(): array
    {
        abort_unless(static::canView(), 403);

        $this->validarTurma();

        return app(SerieEscolar::class)->consultar(static::$registro, $this->tipoPeriodo(), $this->inicio(), $this->turma);
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return [
            'labels' => array_column($this->barras, 'rotulo'),
            'datas' => array_column($this->barras, 'data'),
            'datasets' => [[
                'label' => $this->getHeading(),
                'data' => array_column($this->barras, 'total'),
                'backgroundColor' => $this->barColor,
                'borderRadius' => 3,
                'borderWidth' => 0,
                'maxBarThickness' => 32,
            ]],
        ];
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
            {
                locale: 'pt-BR',
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 0 },
                interaction: { mode: 'index', intersect: false, axis: 'x' },
                scales: {
                    x: { ticks: { maxRotation: 0, autoSkip: true, autoSkipPadding: 5 } },
                    y: { beginAtZero: true, min: 0, suggestedMax: 1, ticks: { precision: 0, maxTicksLimit: 6 } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: (items) => items[0].chart.data.datas[items[0].dataIndex],
                            label: (item) => 'Quantidade: ' + item.formattedValue
                        }
                    }
                }
            }
            JS);
    }
}
