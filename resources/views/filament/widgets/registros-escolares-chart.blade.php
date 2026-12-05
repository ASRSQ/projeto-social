@php
    $id = $this->getId();
    $total = array_sum(array_column($this->barras, 'total'));
@endphp

<x-filament-widgets::widget class="school-chart fi-wi-chart">
    <x-filament::section :heading="$this->getHeading()">
        <div class="school-chart-controls" aria-label="Filtros de {{ $this->getHeading() }}">
            <div>
                <label for="{{ $id }}-turma">Turma</label>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="{{ $id }}-turma" wire:model.live="turma">
                        <option value="">Todas as turmas</option>
                        @foreach ($this->turmas as $turmaId => $label)
                            <option value="{{ $turmaId }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
            <div>
                <label for="{{ $id }}-periodo">Período</label>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="{{ $id }}-periodo" wire:model.live="periodo">
                        <option value="semana">Semana</option>
                        <option value="mes">Mês</option>
                        <option value="ano">Ano</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
        </div>

        @error('turma') <p role="alert">{{ $message }}</p> @enderror
        @error('periodo') <p role="alert">{{ $message }}</p> @enderror

        <div class="school-chart-summary">
            <div aria-live="polite">
                <p class="school-chart-total">{{ number_format($total, 0, ',', '.') }} <span>no período</span></p>
                <p id="{{ $id }}-intervalo">{{ $this->intervalo() }}</p>
            </div>
            <div class="school-chart-navigation" role="group" aria-label="Navegar entre períodos">
                <x-filament::icon-button icon="heroicon-o-chevron-left" color="gray" label="Período anterior"
                    wire:click="anterior" wire:loading.attr="disabled" :disabled="! $this->podeVoltar()" />
                <x-filament::icon-button icon="heroicon-o-chevron-right" color="gray" label="Período seguinte"
                    wire:click="seguinte" wire:loading.attr="disabled" :disabled="$this->deslocamento === 0" />
            </div>
        </div>

        <div class="school-chart-body" wire:loading.class="school-chart-loading">
            <div wire:loading class="school-chart-status" role="status">Atualizando gráfico…</div>
            <div @class(['school-chart-viewport', 'school-chart-viewport-month' => $this->periodo === 'mes'])
                @if ($this->periodo === 'mes')
                    tabindex="0" role="region" aria-label="Gráfico mensal de {{ $this->getHeading() }}"
                @endif
            >
                <div class="school-chart-canvas"
                    x-load
                    x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('chart', 'filament/widgets') }}"
                    wire:ignore
                    x-data="chart({ cachedData: @js($this->getCachedData()), options: @js($this->getOptions()), type: 'bar' })"
                >
                    <canvas x-ref="canvas" role="img" aria-label="{{ $this->getHeading() }}"
                        aria-describedby="{{ $id }}-intervalo" style="max-height: 100%"></canvas>
                    <span x-ref="backgroundColorElement" hidden></span>
                    <span x-ref="borderColorElement" hidden></span>
                    <span x-ref="gridColorElement" class="school-chart-grid-color" hidden></span>
                    <span x-ref="textColorElement" class="school-chart-text-color" hidden></span>
                </div>
            </div>
            @if ($this->periodo === 'mes')
                <p class="school-chart-swipe">Deslize o gráfico para consultar todos os dias.</p>
            @endif
        </div>

        @if ($total === 0)
            <p class="school-chart-empty">Nenhum registro para o período e a turma selecionados.</p>
        @endif

        <details class="school-chart-values">
            <summary>Consultar valores em tabela</summary>
            <table aria-label="Valores de {{ $this->getHeading() }}">
                <thead><tr><th scope="col">Data</th><th scope="col">Quantidade</th></tr></thead>
                <tbody>
                    @foreach ($this->barras as $barra)
                        <tr><th scope="row">{{ $barra['data'] }}</th><td>{{ $barra['total'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </details>
    </x-filament::section>
</x-filament-widgets::widget>
