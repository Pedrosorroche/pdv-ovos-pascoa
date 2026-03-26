@extends('layouts.app')
@section('title', 'Novo Pedido')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-800 mb-0" style="font-weight:800;">Novo Pedido</h2>
        <p class="text-muted mb-0 small">Monte o ovo de páscoa passo a passo</p>
    </div>
    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</div>

<form action="{{ route('pedidos.store') }}" method="POST" id="formPedido">
    @csrf
    <div class="row g-4">
        <!-- ═══ Coluna principal ═══ -->
        <div class="col-lg-8">
            <!-- Cliente -->
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person-fill me-2" style="color:var(--primary)"></i>Cliente</h6>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Nome <span class="text-danger">*</span></label>
                            <input type="text" name="cliente_nome" id="clienteNome"
                                   class="form-control @error('cliente_nome') is-invalid @enderror"
                                   value="{{ old('cliente_nome') }}" placeholder="Nome do cliente" required>
                            @error('cliente_nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Telefone / WhatsApp</label>
                            <input type="text" name="cliente_telefone" id="clienteTelefone"
                                   class="form-control @error('cliente_telefone') is-invalid @enderror"
                                   value="{{ old('cliente_telefone') }}" placeholder="(00) 00000-0000">
                            @error('cliente_telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- ═══ Configurador de Ovo ═══ -->
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center gap-2">
                    <span style="font-size:1.3rem">🥚</span>
                    <h6 class="mb-0 fw-bold">Monte seu Ovo de Páscoa</h6>
                </div>
                <div class="card-body">
                    <!-- Passo 1: Tamanho -->
                    <div class="step-section active" id="stepTamanho">
                        <div class="step-num">1</div>
                        <div class="step-title">Tamanho do Ovo</div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="option-card" onclick="selectOption('tamanho', 'P', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon">🥚</div>
                                    <div class="option-label">Pequeno (P)</div>
                                    <div class="option-desc">350g &mdash; R$ 69,00</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="option-card" onclick="selectOption('tamanho', 'M', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon" style="font-size:2.5rem">🥚</div>
                                    <div class="option-label">Médio (M)</div>
                                    <div class="option-desc">500g &mdash; R$ 89,00</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Passo 2: Chocolate -->
                    <div class="step-section" id="stepChocolate">
                        <div class="step-num">2</div>
                        <div class="step-title">Tipo de Chocolate</div>
                        <div class="row g-3">
                            <div class="col-4">
                                <div class="option-card" onclick="selectOption('tipo_chocolate', 'ao_leite', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon">🍫</div>
                                    <div class="option-label">Ao Leite</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="option-card" onclick="selectOption('tipo_chocolate', 'meio_amargo', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon">🍫</div>
                                    <div class="option-label">Meio Amargo</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="option-card" onclick="selectOption('tipo_chocolate', 'branco', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon">🤍</div>
                                    <div class="option-label">Branco</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Passo 3: Casca -->
                    <div class="step-section" id="stepCasca">
                        <div class="step-num">3</div>
                        <div class="step-title">Tipo de Casca</div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="option-card" onclick="selectOption('tipo_casca', 'normal', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon">🟤</div>
                                    <div class="option-label">Normal</div>
                                    <div class="option-desc">Casca lisa tradicional</div>
                                    <div class="text-success small fw-bold mt-1">Incluso</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="option-card" onclick="selectOption('tipo_casca', 'trufada', this)">
                                    <div class="check-badge"><i class="bi bi-check"></i></div>
                                    <div class="option-icon">✨</div>
                                    <div class="option-label">Trufada</div>
                                    <div class="option-desc">Casca com brigadeiro</div>
                                    <div class="text-warning small fw-bold mt-1">+ R$ 8,00</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Passo 4: Recheio -->
                    <div class="step-section" id="stepRecheio">
                        <div class="step-num">4</div>
                        <div class="step-title">Sabor do Recheio</div>

                        @foreach($sabores as $tierKey => $tier)
                        <div class="mb-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fw-bold small">{{ $tier['label'] }}</span>
                                @if($tier['adicional'] > 0)
                                    <span class="badge bg-warning text-dark" style="font-size:.7rem">+ R$ {{ number_format($tier['adicional'], 2, ',', '.') }}</span>
                                @else
                                    <span class="badge bg-success" style="font-size:.7rem">Incluso</span>
                                @endif
                            </div>
                            <div id="saboresGrid_{{ $tierKey }}">
                                @foreach($tier['itens'] as $sabor)
                                    <span class="sabor-chip" onclick="selectSabor('{{ $sabor }}', this)" data-tier="{{ $tierKey }}">{{ $sabor }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Quantidade + Adicionar -->
                    <div class="step-section" id="stepQuantidade" style="opacity:.5">
                        <div class="step-num"><i class="bi bi-cart-plus" style="font-size:.75rem"></i></div>
                        <div class="step-title">Quantidade</div>
                        <div class="d-flex align-items-center gap-3">
                            <div>
                                <input type="number" id="qtdOvo" class="form-control" value="1" min="1" style="width:80px" onchange="updatePreview()">
                            </div>
                            <div id="precoPreview" class="fw-bold fs-5" style="color:var(--primary)"></div>
                            <button type="button" class="btn btn-primary rounded-pill px-4" id="btnAddItem" onclick="addItemToCart()" disabled>
                                <i class="bi bi-plus-lg me-1"></i> Adicionar ao Pedido
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Observações -->
            <div class="card">
                <div class="card-body">
                    <label class="form-label small fw-bold"><i class="bi bi-chat-text me-1"></i>Observações do Pedido</label>
                    <textarea name="observacoes" class="form-control" rows="2" placeholder="Alguma observação especial?">{{ old('observacoes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- ═══ Coluna lateral ═══ -->
        <div class="col-lg-4">
            <!-- Itens do Pedido -->
            <div class="card mb-3" style="border: 2px solid var(--primary-light)">
                <div class="card-header d-flex align-items-center gap-2" style="background: var(--primary-light)">
                    <i class="bi bi-bag-fill" style="color:var(--primary)"></i>
                    <h6 class="mb-0 fw-bold" style="color:var(--primary)">Itens do Pedido</h6>
                    <span class="badge rounded-pill ms-auto" style="background:var(--primary)" id="badgeCount">0</span>
                </div>
                <div class="card-body" id="cartContainer">
                    <div id="cartEmpty" class="text-center py-4 text-muted">
                        <i class="bi bi-basket" style="font-size:2rem; opacity:.4"></i>
                        <p class="small mt-2 mb-0">Nenhum item adicionado.<br>Monte seu ovo ao lado!</p>
                    </div>
                    <div id="cartItems"></div>
                </div>
                <div class="card-footer" style="background:#faf5ff; border-top: 1px solid var(--primary-light)">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Subtotal:</span>
                        <span class="fw-bold" style="color:var(--primary)" id="cartTotal">R$ 0,00</span>
                    </div>
                </div>
            </div>

            <!-- Desconto e Entrada -->
            <div class="card mb-3" id="cardPagamento" style="display:none">
                <div class="card-header d-flex align-items-center gap-2" style="background:#fef3c7">
                    <i class="bi bi-cash-coin" style="color:#d97706"></i>
                    <h6 class="mb-0 fw-bold" style="color:#92400e">Pagamento</h6>
                </div>
                <div class="card-body">
                    <!-- Desconto -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold"><i class="bi bi-tag me-1"></i>Desconto (R$)</label>
                        <input type="number" name="desconto" id="inputDesconto" step="0.01" min="0"
                               class="form-control form-control-sm" value="{{ old('desconto', '0') }}" placeholder="0,00"
                               oninput="updateResumo()">
                    </div>

                    <!-- Entrada -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold"><i class="bi bi-wallet2 me-1"></i>Valor de Entrada (R$)</label>
                        <input type="number" name="valor_entrada" id="inputEntrada" step="0.01" min="0"
                               class="form-control form-control-sm" value="{{ old('valor_entrada') }}" placeholder="0,00"
                               oninput="updateResumo()">
                    </div>

                    <!-- Forma de pagamento da entrada -->
                    <div class="mb-3" id="formaEntradaWrap" style="display:none">
                        <label class="form-label small fw-bold">Forma de Pagamento (Entrada)</label>
                        <select name="forma_pagamento_entrada" id="formaEntrada" class="form-select form-select-sm">
                            <option value="pix" {{ old('forma_pagamento_entrada') == 'pix' ? 'selected' : '' }}>PIX</option>
                            <option value="dinheiro" {{ old('forma_pagamento_entrada') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                            <option value="cartao_credito" {{ old('forma_pagamento_entrada') == 'cartao_credito' ? 'selected' : '' }}>Cartão de Crédito</option>
                            <option value="cartao_debito" {{ old('forma_pagamento_entrada') == 'cartao_debito' ? 'selected' : '' }}>Cartão de Débito</option>
                            <option value="transferencia" {{ old('forma_pagamento_entrada') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                        </select>
                    </div>

                    <!-- Resumo Financeiro -->
                    <div class="border rounded p-2" style="background:#f9fafb; font-size:.85rem">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal dos itens:</span>
                            <span class="fw-bold" id="resumoSubtotal">R$ 0,00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" id="resumoDescontoRow" style="display:none">
                            <span class="text-danger">Desconto:</span>
                            <span class="fw-bold text-danger" id="resumoDesconto">- R$ 0,00</span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold">Total a Pagar:</span>
                            <span class="fw-800 fs-5" style="color:var(--primary); font-weight:800" id="resumoTotal">R$ 0,00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" id="resumoEntradaRow" style="display:none">
                            <span class="text-success">Entrada:</span>
                            <span class="fw-bold text-success" id="resumoEntrada">- R$ 0,00</span>
                        </div>
                        <div class="d-flex justify-content-between" id="resumoFaltanteRow" style="display:none">
                            <span class="fw-bold text-warning">Faltante:</span>
                            <span class="fw-800 text-warning" style="font-weight:800" id="resumoFaltante">R$ 0,00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Entrega -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="tem_entrega" id="temEntrega"
                               value="1" {{ old('tem_entrega') ? 'checked' : '' }}
                               style="width:2.5rem; height:1.25rem;">
                        <label class="form-check-label fw-bold ms-1" for="temEntrega">
                            <i class="bi bi-truck me-1"></i> Entrega?
                        </label>
                    </div>

                    <div id="camposEntrega" style="{{ old('tem_entrega') ? '' : 'display:none' }}">
                        <div class="mb-2">
                            <input type="text" name="logradouro" class="form-control form-control-sm @error('logradouro') is-invalid @enderror"
                                   value="{{ old('logradouro') }}" placeholder="Rua, Av...">
                            @error('logradouro')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-4">
                                <input type="text" name="numero" class="form-control form-control-sm" value="{{ old('numero') }}" placeholder="Nº">
                            </div>
                            <div class="col-8">
                                <input type="text" name="complemento" class="form-control form-control-sm" value="{{ old('complemento') }}" placeholder="Complemento">
                            </div>
                        </div>
                        <div class="mb-2">
                            <input type="text" name="bairro" class="form-control form-control-sm" value="{{ old('bairro') }}" placeholder="Bairro">
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-8">
                                <input type="text" name="cidade" class="form-control form-control-sm @error('cidade') is-invalid @enderror"
                                       value="{{ old('cidade') }}" placeholder="Cidade">
                                @error('cidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-4">
                                <input type="text" name="estado" class="form-control form-control-sm" value="{{ old('estado', 'SP') }}" maxlength="2" placeholder="UF">
                            </div>
                        </div>
                        <div class="mb-2">
                            <input type="text" name="cep" class="form-control form-control-sm" value="{{ old('cep') }}" placeholder="CEP" maxlength="9">
                        </div>
                        <textarea name="obs_entrega" class="form-control form-control-sm" rows="2" placeholder="Obs. da entrega">{{ old('obs_entrega') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Botão Salvar -->
            <button type="button" class="btn w-100 py-3 fw-bold fs-5" id="btnSalvar" onclick="submitPedido()"
                    style="background: linear-gradient(135deg, var(--primary), #a855f7); color:#fff; border:none; border-radius:.75rem;"
                    disabled>
                <i class="bi bi-check-circle me-2"></i>Salvar Pedido
            </button>
            <p class="text-center text-muted small mt-2" id="msgSalvar">Adicione ao menos um item para salvar</p>
        </div>
    </div>

    <!-- Hidden inputs for items (populated by JS) -->
    <div id="hiddenItems"></div>
</form>

@if($errors->any())
<div class="alert alert-danger mt-4">
    <strong>Verifique os erros:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@endsection

@push('scripts')
<script>
const precoBase = @json($precoBase);
const adicionalCasca = @json($adicionalCasca);
const saboresTiers = @json($sabores);
const tamanhoLabels = { P: 'Pequeno (P) 350g', M: 'Médio (M) 500g' };
const chocolateLabels = { ao_leite: 'Ao Leite', meio_amargo: 'Meio Amargo', branco: 'Branco' };
const cascaLabels = { normal: 'Normal', trufada: 'Trufada' };

let currentEgg = { tamanho: null, tipo_chocolate: null, tipo_casca: null, sabor_recheio: null };
let itens = [];

function selectOption(field, value, el) {
    el.closest('.row').querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    currentEgg[field] = value;

    const stepMap = { tamanho: 'stepChocolate', tipo_chocolate: 'stepCasca', tipo_casca: 'stepRecheio' };
    if (stepMap[field]) {
        document.getElementById(stepMap[field]).classList.add('active');
    }

    document.getElementById('step' + capitalize(field)).classList.remove('active');
    document.getElementById('step' + capitalize(field)).classList.add('completed');

    updatePreview();
    checkCanAdd();
}

function capitalize(str) {
    const map = { tamanho: 'Tamanho', tipo_chocolate: 'Chocolate', tipo_casca: 'Casca', sabor_recheio: 'Recheio' };
    return map[str] || str;
}

function selectSabor(sabor, el) {
    document.querySelectorAll('.sabor-chip').forEach(c => c.classList.remove('selected'));
    if (el) el.classList.add('selected');
    currentEgg.sabor_recheio = sabor;

    document.getElementById('stepRecheio').classList.remove('active');
    document.getElementById('stepRecheio').classList.add('completed');

    updatePreview();
    checkCanAdd();
}

function checkCanAdd() {
    const ready = currentEgg.tamanho && currentEgg.tipo_chocolate && currentEgg.tipo_casca && currentEgg.sabor_recheio;
    document.getElementById('btnAddItem').disabled = !ready;
    document.getElementById('stepQuantidade').style.opacity = ready ? '1' : '.5';
}

function getSaborAdicional(sabor) {
    for (const [tier, data] of Object.entries(saboresTiers)) {
        if (data.itens.includes(sabor)) {
            return data.adicional;
        }
    }
    return 0;
}

function getSaborTierLabel(sabor) {
    for (const [tier, data] of Object.entries(saboresTiers)) {
        if (data.itens.includes(sabor)) {
            return data.label;
        }
    }
    return '';
}

function getPrecoUnitario() {
    if (!currentEgg.tamanho || !currentEgg.tipo_casca) return 0;
    let preco = precoBase[currentEgg.tamanho] || 0;
    preco += adicionalCasca[currentEgg.tipo_casca] || 0;
    if (currentEgg.sabor_recheio) {
        preco += getSaborAdicional(currentEgg.sabor_recheio);
    }
    return preco;
}

function updatePreview() {
    const preco = getPrecoUnitario();
    const qtd = parseInt(document.getElementById('qtdOvo').value) || 1;
    const total = preco * qtd;
    const el = document.getElementById('precoPreview');
    if (total > 0) {
        let breakdown = formatMoney(precoBase[currentEgg.tamanho]);
        const cascaAdd = adicionalCasca[currentEgg.tipo_casca] || 0;
        const saborAdd = currentEgg.sabor_recheio ? getSaborAdicional(currentEgg.sabor_recheio) : 0;
        if (cascaAdd > 0 || saborAdd > 0) {
            let parts = [];
            if (cascaAdd > 0) parts.push('casca +' + formatMoney(cascaAdd));
            if (saborAdd > 0) parts.push('sabor +' + formatMoney(saborAdd));
            breakdown += ' (' + parts.join(', ') + ')';
        }
        el.innerHTML = `<span>${formatMoney(total)}</span><br><small class="text-muted fw-normal" style="font-size:.7rem">${qtd > 1 ? qtd + 'x ' : ''}${breakdown}</small>`;
    } else {
        el.innerHTML = '';
    }
}

function formatMoney(v) {
    return 'R$ ' + v.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function addItemToCart() {
    const qtd = parseInt(document.getElementById('qtdOvo').value) || 1;
    const preco = getPrecoUnitario();

    itens.push({
        tamanho: currentEgg.tamanho,
        tipo_chocolate: currentEgg.tipo_chocolate,
        tipo_casca: currentEgg.tipo_casca,
        sabor_recheio: currentEgg.sabor_recheio,
        quantidade: qtd,
        preco_unitario: preco,
    });

    resetConfigurator();
    renderCart();
}

function resetConfigurator() {
    currentEgg = { tamanho: null, tipo_chocolate: null, tipo_casca: null, sabor_recheio: null };

    document.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
    document.querySelectorAll('.sabor-chip').forEach(c => c.classList.remove('selected'));
    document.getElementById('qtdOvo').value = 1;
    document.getElementById('precoPreview').innerHTML = '';
    document.getElementById('btnAddItem').disabled = true;
    document.getElementById('stepQuantidade').style.opacity = '.5';

    ['stepTamanho', 'stepChocolate', 'stepCasca', 'stepRecheio'].forEach(id => {
        document.getElementById(id).classList.remove('active', 'completed');
    });
    document.getElementById('stepTamanho').classList.add('active');
}

function removeItem(index) {
    itens.splice(index, 1);
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const empty = document.getElementById('cartEmpty');
    const badge = document.getElementById('badgeCount');
    const totalEl = document.getElementById('cartTotal');
    const btnSalvar = document.getElementById('btnSalvar');
    const msgSalvar = document.getElementById('msgSalvar');

    if (itens.length === 0) {
        container.innerHTML = '';
        empty.style.display = '';
        badge.textContent = '0';
        totalEl.textContent = 'R$ 0,00';
        btnSalvar.disabled = true;
        msgSalvar.style.display = '';
        return;
    }

    empty.style.display = 'none';
    btnSalvar.disabled = false;
    msgSalvar.style.display = 'none';
    badge.textContent = itens.length;

    let total = 0;
    let html = '';
    itens.forEach((item, i) => {
        const sub = item.preco_unitario * item.quantidade;
        total += sub;
        const tierLabel = getSaborTierLabel(item.sabor_recheio);
        html += `
            <div class="cart-item">
                <div>
                    <div class="fw-bold small">Ovo ${tamanhoLabels[item.tamanho]}</div>
                    <div class="cart-item-badges">
                        <span class="badge bg-secondary">${chocolateLabels[item.tipo_chocolate]}</span>
                        <span class="badge ${item.tipo_casca === 'trufada' ? 'bg-warning text-dark' : 'bg-light text-dark'}">${cascaLabels[item.tipo_casca]}</span>
                        <span class="badge" style="background:var(--primary)">${item.sabor_recheio}</span>
                        ${tierLabel ? `<span class="badge bg-info text-dark" style="font-size:.6rem">${tierLabel}</span>` : ''}
                    </div>
                    <div class="text-muted small mt-1">${item.quantidade}x ${formatMoney(item.preco_unitario)} = <strong>${formatMoney(sub)}</strong></div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle" onclick="removeItem(${i})" style="width:30px;height:30px;padding:0">
                    <i class="bi bi-x"></i>
                </button>
            </div>`;
    });

    container.innerHTML = html;
    totalEl.textContent = formatMoney(total);
    updateResumo();
}

function getCartSubtotal() {
    return itens.reduce((sum, item) => sum + item.preco_unitario * item.quantidade, 0);
}

function updateResumo() {
    const subtotal = getCartSubtotal();
    const desconto = parseFloat(document.getElementById('inputDesconto').value) || 0;
    const entrada = parseFloat(document.getElementById('inputEntrada').value) || 0;
    const totalPagar = Math.max(0, subtotal - desconto);
    const faltante = Math.max(0, totalPagar - entrada);

    document.getElementById('resumoSubtotal').textContent = formatMoney(subtotal);

    const descontoRow = document.getElementById('resumoDescontoRow');
    if (desconto > 0) {
        descontoRow.style.display = '';
        document.getElementById('resumoDesconto').textContent = '- ' + formatMoney(desconto);
    } else {
        descontoRow.style.display = 'none';
    }

    document.getElementById('resumoTotal').textContent = formatMoney(totalPagar);

    const entradaRow = document.getElementById('resumoEntradaRow');
    const faltanteRow = document.getElementById('resumoFaltanteRow');
    const formaWrap = document.getElementById('formaEntradaWrap');
    if (entrada > 0) {
        entradaRow.style.display = '';
        document.getElementById('resumoEntrada').textContent = '- ' + formatMoney(entrada);
        faltanteRow.style.display = '';
        document.getElementById('resumoFaltante').textContent = formatMoney(faltante);
        formaWrap.style.display = '';
    } else {
        entradaRow.style.display = 'none';
        faltanteRow.style.display = 'none';
        formaWrap.style.display = 'none';
    }

    // Show/hide payment card
    document.getElementById('cardPagamento').style.display = itens.length > 0 ? '' : 'none';
}

function submitPedido() {
    if (itens.length === 0) return;

    const hidden = document.getElementById('hiddenItems');
    hidden.innerHTML = '';

    itens.forEach((item, i) => {
        Object.keys(item).forEach(key => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `itens[${i}][${key}]`;
            input.value = item[key];
            hidden.appendChild(input);
        });
    });

    document.getElementById('formPedido').submit();
}

document.getElementById('temEntrega').addEventListener('change', function() {
    document.getElementById('camposEntrega').style.display = this.checked ? '' : 'none';
});
</script>
@endpush
