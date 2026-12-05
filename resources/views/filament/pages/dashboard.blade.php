<x-filament-panels::page>
    <div class="school-dashboard">
        @if ($indicadores = $this->indicadores())
            <section aria-label="Indicadores escolares" class="school-indicators">
                @foreach ($indicadores as [$label, $icon, $total])
                    <article class="school-metric">
                        <span class="school-metric-icon" aria-hidden="true">
                            <x-filament::icon :icon="$icon" />
                        </span>
                        <dl>
                            <dt>{{ $label }}</dt>
                            <dd>{{ number_format($total, 0, ',', '.') }}</dd>
                        </dl>
                    </article>
                @endforeach
            </section>
        @endif

        <div class="school-charts">
            @foreach ($this->getWidgets() as $widget)
                @if ($widget::canView())
                    @livewire($widget, [], key($widget))
                @endif
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
