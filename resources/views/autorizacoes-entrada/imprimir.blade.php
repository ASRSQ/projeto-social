<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autorização de entrada — {{ $autorizacao->aluno?->nome }}</title>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; color: #17211c; font: 11pt/1.4 Arial, Helvetica, sans-serif; }
        body { background: #eef1ef; }
        .toolbar { width: 210mm; margin: 12px auto; display: flex; justify-content: flex-end; }
        .toolbar button { min-height: 44px; border: 0; border-radius: 8px; padding: 10px 18px; background: #14533c; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; }
        .toolbar button:focus-visible { outline: 3px solid #d4983e; outline-offset: 3px; }
        .folha { width: 210mm; height: 297mm; margin: 0 auto 16px; padding: 10mm; display: grid; place-items: center; background: white; box-shadow: 0 2px 14px #14221a24; }
        .autorizacao { width: 188mm; min-height: 270mm; padding: 12mm; border: 1px solid #75857c; display: flex; flex-direction: column; gap: 10mm; }
        .cabecalho-autorizacao { text-align: center; padding-bottom: 6mm; border-bottom: 2px solid #14533c; }
        .logos-institucionais { display: grid; grid-template-columns: 1fr .7fr 1.45fr; align-items: center; gap: 5mm; width: 100%; margin: 0 auto 5mm; }
        .logos-institucionais img { display: block; width: 100%; height: 24mm; object-fit: contain; }
        .nome-escola { margin: 0 0 5mm; color: #14533c; font-size: 13pt; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; }
        .tipo-documento { margin: 0; font-size: 17pt; font-weight: 700; text-transform: uppercase; }
        .identificacao, .horarios { display: grid; grid-template-columns: 1fr 1fr; gap: 8mm; }
        .identificacao > div, .horarios > div { min-width: 0; display: flex; flex-direction: column; gap: 2mm; }
        .rotulo { color: #46574d; font-size: 9pt; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; }
        .identificacao strong, .horarios strong { padding: 0 0 2mm; border-bottom: 1px solid #77857c; font-size: 14pt; overflow-wrap: anywhere; }
        .texto-autorizacao { min-height: 38mm; }
        .texto-autorizacao p { min-height: 28mm; margin: 2mm 0 0; padding: 3mm; border: 1px solid #a5afa9; white-space: pre-wrap; overflow-wrap: anywhere; }
        .data-autorizacao { margin: 0; text-align: center; font-size: 13pt; }
        .assinatura { width: 110mm; margin: auto auto 0; text-align: center; }
        .assinatura .linha-assinatura { display: block; border-top: 1px solid #17211c; }
        .assinatura .nome-assinante { display: block; padding-top: 2mm; font-size: 11pt; }
        .assinatura .cargo-assinante { display: block; padding-top: 1mm; font-size: 9pt; text-transform: uppercase; }
        @page { size: A4 portrait; margin: 0; }
        @media print {
            html, body { width: 210mm; height: 297mm; background: #fff; }
            .toolbar { display: none; }
            .folha { margin: 0; box-shadow: none; }
        }
        @media (max-width: 720px) {
            .toolbar, .folha { width: 100%; }
            .toolbar { padding: 0 12px; }
            .folha { height: auto; min-height: 100vh; padding: 16px; }
            .autorizacao { width: 100%; min-height: 80vh; padding: 24px; }
            .identificacao, .horarios { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Imprimir / Salvar como PDF</button></div>
    <main class="folha">
        @include('autorizacoes-entrada._formulario', ['autorizacao' => $autorizacao])
    </main>
</body>
</html>
