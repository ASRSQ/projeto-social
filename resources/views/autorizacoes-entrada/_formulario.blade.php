@php
    $compacta = $compacta ?? false;
    $aluno = $autorizacao->aluno;
    $turma = $aluno?->turma;
@endphp

<article class="autorizacao {{ $compacta ? 'compacta' : '' }}">
    <header class="cabecalho-autorizacao">
        <div class="logos-institucionais" aria-label="Instituições responsáveis">
            <img src="{{ asset('images/autorizacoes-entrada/governo-ceara.jpg') }}" alt="Governo do Estado do Ceará — Secretaria da Educação">
            <img src="{{ asset('images/autorizacoes-entrada/eeep-monsenhor-luis-ximenes-freire.jpg') }}" alt="EEEP Monsenhor Luís Ximenes Freire">
            <img src="{{ asset('images/autorizacoes-entrada/crede-caninde.jpg') }}" alt="7ª CREDE — Canindé">
        </div>
        <p class="nome-escola">EEEP Monsenhor Luís Ximenes Freire</p>
        <p class="tipo-documento">Autorização para entrar em sala após às 7h</p>
    </header>

    <section class="identificacao">
        <div><span class="rotulo">Aluno(a)</span><strong>{{ $aluno?->nome ?? '—' }}</strong></div>
        <div><span class="rotulo">Ano / curso</span><strong>{{ $turma?->serie ?? '—' }} · {{ $turma?->curso ?? '—' }}</strong></div>
    </section>

    <section class="horarios">
        <div><span class="rotulo">Hora da chegada</span><strong>{{ substr((string) $autorizacao->hora_chegada, 0, 5) }}</strong></div>
    </section>

    <section class="texto-autorizacao">
        <span class="rotulo">Motivo do atraso</span>
        <p>{{ $autorizacao->motivo_atraso }}</p>
    </section>

    <p class="data-autorizacao">Data: <strong>{{ $autorizacao->data_autorizacao?->format('d/m/Y') }}</strong></p>

    <footer class="assinatura">
        <span class="linha-assinatura"></span>
        <strong class="nome-assinante">{{ $autorizacao->criadoPor?->name ?? '—' }}</strong>
        <small class="cargo-assinante">Coordenador(a) escolar</small>
    </footer>
</article>
