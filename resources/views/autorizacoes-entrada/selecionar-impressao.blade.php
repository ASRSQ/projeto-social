<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selecionar autorizações para impressão</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px 16px; background: #f1f4f2; color: #17211c; font: 16px/1.5 Arial, Helvetica, sans-serif; }
        main { width: min(800px, 100%); margin: 0 auto; padding: 28px; background: white; border: 1px solid #dce3de; border-radius: 14px; }
        h1 { margin: 0 0 8px; color: #14533c; font-size: 24px; }
        p { margin: 0 0 20px; color: #45564c; }
        .list { display: grid; gap: 9px; max-height: 62vh; overflow-y: auto; margin-bottom: 20px; }
        label { display: flex; min-height: 52px; align-items: flex-start; gap: 12px; padding: 13px; border: 1px solid #dce3de; border-radius: 9px; cursor: pointer; }
        label:hover { background: #f4f8f5; }
        input { width: 18px; height: 18px; margin: 2px 0 0; accent-color: #14533c; }
        input:focus-visible, button:focus-visible { outline: 3px solid #c98e35; outline-offset: 3px; }
        button { min-height: 46px; border: 0; border-radius: 8px; padding: 11px 18px; background: #14533c; color: white; font-size: 15px; font-weight: 700; cursor: pointer; }
        button:disabled { opacity: .52; cursor: not-allowed; }
        .count { margin: 0 0 12px; font-size: 14px; font-weight: 700; }
        .empty { padding: 16px; color: #45564c; background: #f4f8f5; border-radius: 9px; }
        @media (max-width: 520px) { body { padding: 12px; } main { padding: 20px; } h1 { font-size: 21px; } }
    </style>
</head>
<body>
    <main>
        <h1>Imprimir autorizações de entrada</h1>
        <p>Escolha de 2 a 4 autorizações. A impressão organiza até quatro formulários em uma folha A4.</p>
        <form method="get" action="{{ route('autorizacoes-entrada.imprimir-lote') }}">
            <p class="count" aria-live="polite"><span id="selected-count">0</span> de 4 selecionadas</p>
            <div class="list">
                @forelse ($autorizacoes as $autorizacao)
                    <label>
                        <input type="checkbox" name="ids[]" value="{{ $autorizacao->id }}">
                        <span>{{ $autorizacao->data_autorizacao?->format('d/m/Y') }} — {{ $autorizacao->aluno?->nome }} — {{ $autorizacao->aluno?->turma?->serie }} · {{ $autorizacao->aluno?->turma?->curso }}</span>
                    </label>
                @empty
                    <div class="empty">Nenhuma autorização disponível para impressão.</div>
                @endforelse
            </div>
            <button type="submit" @disabled($autorizacoes->count() < 2)>Abrir impressão</button>
        </form>
    </main>
    <script>
        const form = document.querySelector('form');
        const boxes = [...form.querySelectorAll('input[name="ids[]"]')];
        const submit = form.querySelector('button[type="submit"]');
        const count = document.getElementById('selected-count');
        const update = () => {
            const selected = boxes.filter((box) => box.checked).length;
            count.textContent = selected;
            submit.disabled = selected < 2 || selected > 4;
            boxes.forEach((box) => { box.disabled = !box.checked && selected >= 4; });
        };
        form.addEventListener('change', update);
        update();
    </script>
</body>
</html>
