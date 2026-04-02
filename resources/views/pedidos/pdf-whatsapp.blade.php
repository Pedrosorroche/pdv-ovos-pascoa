<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resumo do Pedido #{{ $pedido->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            line-height: 1.45;
            margin: 24px 28px;
        }

        .stripe {
            height: 8px;
            background: #7c3aed;
            margin: -24px -28px 18px;
        }

        .badge-num {
            font-size: 11px;
            color: #7c3aed;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 2px;
        }

        .meta {
            color: #6b7280;
            font-size: 10px;
        }

        .divider {
            border: 0;
            border-top: 1px solid #e5e7eb;
            margin: 12px 0;
        }

        .row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .row td {
            border: 0;
            padding: 2px 0;
            vertical-align: top;
        }

        .row .key {
            color: #6b7280;
            width: 38%;
        }

        .row .val {
            font-weight: 500;
        }

        .section-head {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #7c3aed;
            margin: 14px 0 6px;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
        }

        .items th {
            background: #f5f3ff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #4b5563;
            border-bottom: 1px solid #ddd6fe;
            padding: 5px 6px;
            text-align: left;
        }

        .items td {
            border-bottom: 1px solid #f3f4f6;
            padding: 6px;
            font-size: 11.5px;
        }

        .items .text-right {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .items .spec {
            color: #6b7280;
            font-size: 10.5px;
        }

        .totals {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .totals td {
            padding: 3px 6px;
            font-size: 11.5px;
        }

        .totals .text-right {
            text-align: right;
        }

        .totals tr.grand td {
            padding-top: 7px;
            padding-bottom: 7px;
            border-top: 1px solid #111827;
            border-bottom: 1px solid #111827;
        }

        .totals .grand .key {
            font-weight: 700;
        }

        .totals .grand .val {
            font-size: 16px;
            font-weight: 700;
            color: #7c3aed;
        }

        .totals .saldo .val {
            color: #b45309;
            font-weight: 700;
        }

        .totals .pago .val {
            color: #16a34a;
        }

        .box {
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            padding: 8px 10px;
            background: #fafafa;
            font-size: 11px;
            margin-top: 6px;
        }

        .footer {
            margin-top: 16px;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="stripe"></div>

    <div class="badge-num">Pedido #{{ $pedido->id }}</div>
    <div class="title">{{ $pedido->cliente_nome }}</div>
    <div class="meta">Emitido em {{ now()->format('d/m/Y \a\s H:i') }} &nbsp;&bull;&nbsp; Pedido de {{ $pedido->created_at->format('d/m/Y') }}</div>

    <hr class="divider">

    {{-- Dados do cliente --}}
    <table class="row">
        <tr>
            <td class="key">Telefone</td>
            <td class="val">{{ $pedido->cliente_telefone ?: '—' }}</td>
        </tr>
        <tr>
            <td class="key">Entrega</td>
            <td class="val">{{ $pedido->tem_entrega ? 'Sim, com entrega' : 'Retirada no local' }}</td>
        </tr>
    </table>

    {{-- Itens --}}
    <div class="section-head">Itens do Pedido</div>
    <table class="items">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Sabor / Casca</th>
                <th class="text-right">Qtd</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedido->itens as $item)
                <tr>
                    <td>
                        Ovo {{ $item->tamanho }}<br>
                        <span class="spec">{{ ['ao_leite'=>'Ao Leite','meio_amargo'=>'Meio Amargo','branco'=>'Branco'][$item->tipo_chocolate] ?? $item->tipo_chocolate }}</span>
                    </td>
                    <td>
                        {{ $item->sabor_recheio }}<br>
                        <span class="spec">Casca {{ ucfirst($item->tipo_casca) }}</span>
                    </td>
                    <td class="text-right">{{ $item->quantidade }}x</td>
                    <td class="text-right">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totais --}}
    <table class="totals">
        @if($pedido->desconto > 0)
            <tr>
                <td class="key">Subtotal</td>
                <td class="text-right">R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="key">Desconto</td>
                <td class="text-right">- R$ {{ number_format($pedido->desconto, 2, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="grand">
            <td class="key">TOTAL</td>
            <td class="text-right val">R$ {{ number_format($valorFinal, 2, ',', '.') }}</td>
        </tr>
        <tr class="pago">
            <td class="key">Ja pago</td>
            <td class="text-right val">R$ {{ number_format($totalPago, 2, ',', '.') }}</td>
        </tr>
        @if($saldo > 0)
            <tr class="saldo">
                <td class="key">Saldo em aberto</td>
                <td class="text-right val">R$ {{ number_format($saldo, 2, ',', '.') }}</td>
            </tr>
        @else
            <tr>
                <td class="key">Situacao</td>
                <td class="text-right" style="color:#16a34a;font-weight:700;">Quitado ✓</td>
            </tr>
        @endif
    </table>

    {{-- Endereco de entrega --}}
    @if($pedido->tem_entrega && $pedido->entrega)
        <div class="section-head">Endereco de Entrega</div>
        <div class="box">
            {{ $pedido->entrega->logradouro }}{{ $pedido->entrega->numero ? ', ' . $pedido->entrega->numero : '' }}
            @if($pedido->entrega->complemento) — {{ $pedido->entrega->complemento }}@endif
            <br>
            {{ $pedido->entrega->bairro ? $pedido->entrega->bairro . ' — ' : '' }}{{ $pedido->entrega->cidade }} / {{ $pedido->entrega->estado }}
            @if($pedido->entrega->cep) &nbsp;· CEP {{ $pedido->entrega->cep }}@endif
        </div>
    @endif

    {{-- Observacoes --}}
    @if($pedido->observacoes)
        <div class="section-head">Observacoes</div>
        <div class="box" style="border-left:3px solid #7c3aed;">{{ $pedido->observacoes }}</div>
    @endif

    <div class="footer">Este resumo foi gerado automaticamente e nao tem validade legal como nota fiscal.</div>
</body>
</html>
