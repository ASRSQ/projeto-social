<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Impressão de autorizações de entrada</title>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; color: #17211c; font: 8pt/1.25 Arial, Helvetica, sans-serif; }
        body { background: #eef1ef; }
        .toolbar { width: 210mm; margin: 12px auto; display: flex; justify-content: flex-end; }
        .toolbar button { min-height: 44px; border: 0; border-radius: 8px; padding: 9px 16px; background: #14533c; color: white; font-size: 14px; font-weight: 700; cursor: pointer; }
        .sheet { width: 210mm; height: 297mm; margin: 0 auto 16px; display: grid; grid-template-columns: repeat(2, 105mm); grid-template-rows: repeat(2, 148.5mm); background: white; box-shadow: 0 2px 14px #14221a24; }
        .slot { width: 105mm; height: 148.5mm; padding: 2mm; overflow: hidden; }
        .autorizacao.compacta { width: 101mm; height: 144.5mm; padding: 4mm; border: 1px solid #78857d; display: flex; flex-direction: column; gap: 3mm; }
        .compacta .cabecalho-autorizacao { padding-bottom: 2.5mm; border-bottom: 1.2px solid #14533c; text-align: center; }
        .compacta .logos-institucionais { display: grid; grid-template-columns: 1fr .7fr 1.45fr; align-items: center; gap: 1mm; width: 100%; margin: 0 auto 2mm; }
        .compacta .logos-institucionais img { display: block; width: 100%; height: 11mm; object-fit: contain; }
        .compacta .nome-escola { margin: 0 0 1.5mm; color: #14533c; font-size: 7pt; font-weight: 700; text-transform: uppercase; }
        .compacta .tipo-documento { margin: 0; font-size: 9pt; font-weight: 700; text-transform: uppercase; }
        .compacta .identificacao, .compacta .horarios { display: grid; grid-template-columns: 1fr 1fr; gap: 3mm; }
        .compacta .identificacao > div, .compacta .horarios > div { display: flex; min-width: 0; flex-direction: column; gap: 1mm; }
        .compacta .rotulo { color: #46574d; font-size: 6pt; font-weight: 700; letter-spacing: .2px; text-transform: uppercase; }
        .compacta .identificacao strong, .compacta .horarios strong { min-height: 5mm; padding-bottom: 1mm; border-bottom: 1px solid #77857c; font-size: 7.5pt; overflow-wrap: anywhere; }
        .compacta .texto-autorizacao { min-height: 21mm; }
        .compacta .texto-autorizacao p { height: 15mm; margin: 1mm 0 0; padding: 1.5mm; border: 1px solid #a5afa9; font-size: 7pt; white-space: pre-wrap; overflow: hidden; overflow-wrap: anywhere; }
        .compacta .data-autorizacao { margin: 0; text-align: center; font-size: 8pt; }
        .compacta .assinatura { width: 65mm; margin: auto auto 0; text-align: center; }
        .compacta .assinatura .linha-assinatura { display: block; border-top: 1px solid #17211c; }
        .compacta .assinatura .nome-assinante { display: block; padding-top: 1mm; font-size: 7pt; }
        .compacta .assinatura .cargo-assinante { display: block; padding-top: .5mm; font-size: 6pt; text-transform: uppercase; }
        @page { size: A4 portrait; margin: 0; }
        @media print {
            html, body { width: 210mm; height: 297mm; background: white; }
            .toolbar { display: none; }
            .sheet { margin: 0; box-shadow: none; break-after: page; }
            .sheet:last-child { break-after: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Imprimir / Salvar como PDF</button></div>
    @foreach ($autorizacoes->chunk(4) as $grupo)
        <main class="sheet">
            @foreach ($grupo as $autorizacao)
                <div class="slot">@include('autorizacoes-entrada._formulario', ['autorizacao' => $autorizacao, 'compacta' => true])</div>
            @endforeach
        </main>
    @endforeach
</body>
</html>
