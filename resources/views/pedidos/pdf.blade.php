<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Proposta Comercial - Pedido #{{ $pedido->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
            line-height: 1.4;
            margin: 26px;
        }

        .topline {
            height: 8px;
            background: #0f172a;
            margin: -26px -26px 18px;
        }

        .company {
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .title {
            font-size: 22px;
            margin: 0;
            color: #0f172a;
            letter-spacing: 0.3px;
        }

        .subtitle {
            margin-top: 4px;
            color: #6b7280;
            font-size: 11px;
        }

        .header-grid {
            width: 100%;
            margin-top: 10px;
            margin-bottom: 18px;
        }

        .header-grid td {
            width: 50%;
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            vertical-align: top;
        }

        .label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .value {
            font-size: 12px;
            color: #111827;
        }

        .section {
            margin-bottom: 14px;
        }

        .section-title {
            background: #111827;
            color: #f9fafb;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 7px 10px;
            margin: 0;
        }

        .tbl {
            width: 100%;
            border-collapse: collapse;
        }

        .tbl th,
        .tbl td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            vertical-align: top;
        }

        .tbl th {
            background: #f3f4f6;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            width: 48%;
            margin-left: auto;
            margin-top: 8px;
        }

        .totals td {
            border: 0;
            border-bottom: 1px solid #d1d5db;
            padding: 6px 0;
        }

        .totals .row-final td {
            border-top: 1px solid #111827;
            border-bottom: 1px solid #111827;
            padding-top: 7px;
            padding-bottom: 7px;
        }

        .totals .final-value {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .pill {
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            padding: 2px 8px;
            font-size: 10px;
            color: #334155;
            display: inline-block;
        }

        .terms {
            width: 100%;
            border-collapse: collapse;
        }

        .terms td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            width: 50%;
            vertical-align: top;
        }

        .accept {
            margin-top: 16px;
            border: 1px dashed #9ca3af;
            padding: 10px;
        }

        .accept-line {
            margin-top: 24px;
            border-top: 1px solid #6b7280;
            width: 70%;
            padding-top: 4px;
            font-size: 10px;
            color: #6b7280;
        }

        .footer {
            margin-top: 14px;
            font-size: 10px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="topline"></div>

    <div class="company">Proposta Comercial</div>
    <h1 class="title">Pedido #{{ $pedido->id }}</h1>
    <div class="subtitle">Emitido em {{ now()->format('d/m/Y H:i') }} | Referencia interna {{ $pedido->id }}</div>

    <table class="header-grid">
        <tr>
            <td>
                <div class="label">Cliente</div>
                <div class="value"><strong>{{ $pedido->cliente_nome }}</strong></div>
                <div class="value">{{ $pedido->cliente_telefone ?: 'Telefone nao informado' }}</div>
            </td>
            <td>
                <div class="label">Condicoes iniciais</div>
                <div class="value">Data do pedido: {{ $pedido->created_at->format('d/m/Y') }}</div>
                <div class="value">Validade desta proposta: {{ $pedido->created_at->copy()->addDays(7)->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="section">
        <p class="section-title">Detalhamento dos Itens</p>
        <table class="tbl">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Especificacoes</th>
                    <th class="text-right">Quantidade</th>
                    <th class="text-right">Valor unitario</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedido->itens as $item)
                    <tr>
                        <td>Ovo tamanho {{ $item->tamanho }}</td>
                        <td>
                            Chocolate: {{ ['ao_leite' => 'Ao Leite', 'meio_amargo' => 'Meio Amargo', 'branco' => 'Branco'][$item->tipo_chocolate] ?? $item->tipo_chocolate }}<br>
                            Casca: {{ ucfirst($item->tipo_casca) }}<br>
                            Sabor: {{ $item->sabor_recheio }}
                        </td>
                        <td class="text-right">{{ $item->quantidade }}</td>
                        <td class="text-right">R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                        <td class="text-right">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td>Subtotal</td>
                <td class="text-right">R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
            </tr>
            @if($pedido->desconto > 0)
                <tr>
                    <td>Desconto comercial</td>
                    <td class="text-right">- R$ {{ number_format($pedido->desconto, 2, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="row-final">
                <td><strong>Valor total da proposta</strong></td>
                <td class="text-right final-value">R$ {{ number_format($valorFinal, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total ja pago</td>
                <td class="text-right">R$ {{ number_format($totalPago, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Saldo em aberto</td>
                <td class="text-right">R$ {{ number_format($saldo, 2, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="section-title">Condicoes Comerciais</p>
        <table class="terms">
            <tr>
                <td>
                    <strong>Forma de fornecimento</strong><br>
                    <span class="pill">{{ $pedido->tem_entrega ? 'Entrega' : 'Retirada no local' }}</span>
                    @if($pedido->tem_entrega && $pedido->entrega)
                        <div style="margin-top:8px;">
                            Endereco: {{ $pedido->entrega->logradouro }}{{ $pedido->entrega->numero ? ', ' . $pedido->entrega->numero : '' }}
                            @if($pedido->entrega->complemento)
                                - {{ $pedido->entrega->complemento }}
                            @endif
                            <br>
                            {{ $pedido->entrega->bairro ? $pedido->entrega->bairro . ' - ' : '' }}{{ $pedido->entrega->cidade }} / {{ $pedido->entrega->estado }}
                            @if($pedido->entrega->cep)
                                - CEP {{ $pedido->entrega->cep }}
                            @endif
                        </div>
                    @endif
                </td>
                <td>
                    <strong>Status atual do pedido</strong><br>
                    <span class="pill">{{ ucfirst($pedido->status) }}</span>
                    @if($pagamentos->count())
                        <div style="margin-top:8px;">
                            <strong>Pagamentos registrados:</strong><br>
                            @foreach($pagamentos as $pagamento)
                                {{ optional($pagamento->data_pagamento)->format('d/m/Y') }} -
                                {{ \App\Models\Pagamento::tiposLabels()[$pagamento->tipo] ?? ucfirst($pagamento->tipo) }} -
                                R$ {{ number_format($pagamento->valor, 2, ',', '.') }}<br>
                            @endforeach
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    @if($pedido->observacoes)
        <div class="section">
            <p class="section-title">Observacoes</p>
            <div style="border:1px solid #d1d5db; border-top:0; padding:10px;">
                {{ $pedido->observacoes }}
            </div>
        </div>
    @endif

    <div class="accept">
        Este documento representa a proposta comercial referente ao pedido acima. A confirmacao pode ocorrer por mensagem ou pagamento de entrada.
        <div class="accept-line">Aceite do cliente (nome e assinatura)</div>
    </div>

    <div class="footer">
        Documento gerado automaticamente pelo sistema de pedidos.
    </div>
</body>
</html>
