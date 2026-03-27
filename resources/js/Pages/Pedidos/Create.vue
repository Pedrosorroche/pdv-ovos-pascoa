<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Novo Pedido</h2>
        <p class="text-muted mb-0 small">Monte o ovo de páscoa passo a passo</p>
      </div>
      <Link :href="route('pedidos.index')" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </Link>
    </div>

    <form @submit.prevent="submit">
      <div class="row g-4">
        <!-- ═══ Coluna Principal ═══ -->
        <div class="col-lg-8">

          <!-- Cliente -->
          <div class="card mb-4">
            <div class="card-body">
              <h6 class="fw-bold mb-3"><i class="bi bi-person-fill me-2" style="color:var(--primary)"></i>Cliente</h6>
              <div class="row g-3">
                <div class="col-md-7">
                  <label class="form-label small fw-bold">Nome <span class="text-danger">*</span></label>
                  <input v-model="form.cliente_nome" type="text" class="form-control"
                         :class="{ 'is-invalid': form.errors.cliente_nome }" placeholder="Nome do cliente" required>
                  <div v-if="form.errors.cliente_nome" class="invalid-feedback">{{ form.errors.cliente_nome }}</div>
                </div>
                <div class="col-md-5">
                  <label class="form-label small fw-bold">Telefone / WhatsApp</label>
                  <input v-model="form.cliente_telefone" type="text" class="form-control" placeholder="(00) 00000-0000">
                </div>
              </div>
            </div>
          </div>

          <!-- Configurador -->
          <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
              <span style="font-size:1.3rem">🥚</span>
              <h6 class="mb-0 fw-bold">Monte seu Ovo de Páscoa</h6>
            </div>
            <div class="card-body">

              <!-- Passo 1: Tamanho -->
              <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="badge rounded-circle d-flex align-items-center justify-content-center"
                        style="width:28px;height:28px;background:var(--primary);font-size:.85rem">1</span>
                  <span class="fw-bold">Tamanho do Ovo</span>
                </div>
                <div class="row g-3">
                  <div class="col-6">
                    <div class="option-card" :class="{ selected: current.tamanho === 'P' }" @click="current.tamanho = 'P'">
                      <div v-if="current.tamanho === 'P'" class="check-badge-vue"><i class="bi bi-check"></i></div>
                      <div class="option-icon">🥚</div>
                      <div class="option-label">Pequeno (P)</div>
                      <div class="option-desc">350g — R$ 69,00</div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="option-card" :class="{ selected: current.tamanho === 'M' }" @click="current.tamanho = 'M'">
                      <div v-if="current.tamanho === 'M'" class="check-badge-vue"><i class="bi bi-check"></i></div>
                      <div class="option-icon" style="font-size:2.5rem">🥚</div>
                      <div class="option-label">Médio (M)</div>
                      <div class="option-desc">500g — R$ 89,00</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Passo 2: Chocolate -->
              <div class="mb-4" v-if="current.tamanho">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="badge rounded-circle d-flex align-items-center justify-content-center"
                        style="width:28px;height:28px;background:var(--primary);font-size:.85rem">2</span>
                  <span class="fw-bold">Tipo de Chocolate</span>
                </div>
                <div class="row g-3">
                  <div class="col-4" v-for="(label, val) in chocolates" :key="val">
                    <div class="option-card" :class="{ selected: current.tipo_chocolate === val }" @click="current.tipo_chocolate = val">
                      <div v-if="current.tipo_chocolate === val" class="check-badge-vue"><i class="bi bi-check"></i></div>
                      <div class="option-icon">🍫</div>
                      <div class="option-label">{{ label }}</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Passo 3: Casca -->
              <div class="mb-4" v-if="current.tipo_chocolate">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="badge rounded-circle d-flex align-items-center justify-content-center"
                        style="width:28px;height:28px;background:var(--primary);font-size:.85rem">3</span>
                  <span class="fw-bold">Tipo de Casca</span>
                </div>
                <div class="row g-3">
                  <div class="col-6">
                    <div class="option-card" :class="{ selected: current.tipo_casca === 'normal' }" @click="current.tipo_casca = 'normal'">
                      <div v-if="current.tipo_casca === 'normal'" class="check-badge-vue"><i class="bi bi-check"></i></div>
                      <div class="option-icon">🟤</div>
                      <div class="option-label">Normal</div>
                      <div class="option-desc">Casca lisa tradicional</div>
                      <div class="text-success small fw-bold mt-1">Incluso</div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="option-card" :class="{ selected: current.tipo_casca === 'trufada' }" @click="current.tipo_casca = 'trufada'">
                      <div v-if="current.tipo_casca === 'trufada'" class="check-badge-vue"><i class="bi bi-check"></i></div>
                      <div class="option-icon">✨</div>
                      <div class="option-label">Trufada</div>
                      <div class="option-desc">Casca com brigadeiro</div>
                      <div class="text-warning small fw-bold mt-1">+ R$ 8,00</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Passo 4: Sabor -->
              <div class="mb-4" v-if="current.tipo_casca">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="badge rounded-circle d-flex align-items-center justify-content-center"
                        style="width:28px;height:28px;background:var(--primary);font-size:.85rem">4</span>
                  <span class="fw-bold">Sabor do Recheio</span>
                </div>
                <div v-for="(tier, tierKey) in sabores" :key="tierKey" class="mb-3">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="fw-bold small">{{ tier.label }}</span>
                    <span v-if="tier.adicional > 0" class="badge bg-warning text-dark" style="font-size:.7rem">
                      + R$ {{ tier.adicional.toFixed(2).replace('.', ',') }}
                    </span>
                    <span v-else class="badge bg-success" style="font-size:.7rem">Incluso</span>
                  </div>
                  <span v-for="sabor in tier.itens" :key="sabor"
                        class="sabor-chip"
                        :class="{ selected: current.sabor_recheio === sabor }"
                        @click="current.sabor_recheio = sabor">
                    {{ sabor }}
                  </span>
                </div>
              </div>

              <!-- Quantidade + Adicionar -->
              <div v-if="current.sabor_recheio" class="d-flex align-items-center gap-3 pt-3 border-top">
                <div>
                  <label class="form-label small fw-bold mb-1">Quantidade</label>
                  <input v-model.number="current.quantidade" type="number" min="1" class="form-control" style="width:80px">
                </div>
                <div>
                  <div class="fw-bold fs-5" style="color:var(--primary)">{{ fmt(precoAtual * current.quantidade) }}</div>
                  <div class="text-muted small">{{ fmt(precoAtual) }} / un.</div>
                </div>
                <button type="button" class="btn btn-primary rounded-pill px-4" @click="addItem">
                  <i class="bi bi-plus-lg me-1"></i> Adicionar ao Pedido
                </button>
              </div>

            </div>
          </div>

          <!-- Observações -->
          <div class="card">
            <div class="card-body">
              <label class="form-label small fw-bold"><i class="bi bi-chat-text me-1"></i>Observações</label>
              <textarea v-model="form.observacoes" class="form-control" rows="2" placeholder="Alguma observação especial?"></textarea>
            </div>
          </div>
        </div>

        <!-- ═══ Coluna Lateral ═══ -->
        <div class="col-lg-4">

          <!-- Carrinho -->
          <div class="card mb-3" style="border: 2px solid var(--primary-light)">
            <div class="card-header d-flex align-items-center gap-2" style="background: var(--primary-light)">
              <i class="bi bi-bag-fill" style="color:var(--primary)"></i>
              <h6 class="mb-0 fw-bold" style="color:var(--primary)">Itens do Pedido</h6>
              <span class="badge rounded-pill ms-auto" style="background:var(--primary)">{{ form.itens.length }}</span>
            </div>
            <div class="card-body">
              <div v-if="!form.itens.length" class="text-center py-4 text-muted">
                <i class="bi bi-basket" style="font-size:2rem; opacity:.4"></i>
                <p class="small mt-2 mb-0">Nenhum item adicionado.<br>Monte seu ovo ao lado!</p>
              </div>
              <div v-for="(item, idx) in form.itens" :key="idx"
                   class="d-flex justify-content-between align-items-start mb-2 p-2 rounded" style="background:#f9fafb">
                <div class="small">
                  <strong>Ovo {{ item.tamanho === 'P' ? 'Pequeno' : 'Médio' }}</strong> × {{ item.quantidade }}<br>
                  <span class="text-muted">{{ chocolatesLabel[item.tipo_chocolate] }} · Casca {{ ucfirst(item.tipo_casca) }}</span><br>
                  <span style="color:var(--primary)">{{ item.sabor_recheio }}</span>
                </div>
                <div class="text-end">
                  <div class="fw-bold small">{{ fmt(item.subtotal) }}</div>
                  <button type="button" class="btn btn-sm text-danger p-0 mt-1" @click="removeItem(idx)">
                    <i class="bi bi-x-circle"></i>
                  </button>
                </div>
              </div>
            </div>
            <div class="card-footer" style="background:#faf5ff; border-top: 1px solid var(--primary-light)">
              <div class="d-flex justify-content-between">
                <span class="text-muted small">Subtotal:</span>
                <span class="fw-bold" style="color:var(--primary)">{{ fmt(subtotal) }}</span>
              </div>
            </div>
          </div>

          <!-- Pagamento -->
          <div v-if="form.itens.length" class="card mb-3">
            <div class="card-header" style="background:#fef3c7">
              <h6 class="mb-0 fw-bold" style="color:#92400e"><i class="bi bi-cash-coin me-1"></i>Pagamento</h6>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label small fw-bold">Desconto (R$)</label>
                <input v-model.number="form.desconto" type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="0,00">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-bold">Valor de Entrada (R$)</label>
                <input v-model.number="form.valor_entrada" type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="0,00">
              </div>
              <div v-if="form.valor_entrada > 0" class="mb-3">
                <label class="form-label small fw-bold">Forma de Pagamento (Entrada)</label>
                <select v-model="form.forma_pagamento_entrada" class="form-select form-select-sm">
                  <option value="pix">PIX</option>
                  <option value="dinheiro">Dinheiro</option>
                  <option value="cartao_credito">Cartão de Crédito</option>
                  <option value="cartao_debito">Cartão de Débito</option>
                  <option value="transferencia">Transferência</option>
                </select>
              </div>
              <!-- Resumo -->
              <div class="border rounded p-2" style="background:#f9fafb; font-size:.85rem">
                <div class="d-flex justify-content-between mb-1">
                  <span class="text-muted">Subtotal:</span>
                  <span class="fw-bold">{{ fmt(subtotal) }}</span>
                </div>
                <div v-if="form.desconto > 0" class="d-flex justify-content-between mb-1">
                  <span class="text-danger">Desconto:</span>
                  <span class="fw-bold text-danger">- {{ fmt(form.desconto) }}</span>
                </div>
                <hr class="my-1">
                <div class="d-flex justify-content-between mb-1">
                  <span class="fw-bold">Total:</span>
                  <span class="fw-bold fs-6" style="color:var(--primary)">{{ fmt(totalFinal) }}</span>
                </div>
                <div v-if="form.valor_entrada > 0" class="d-flex justify-content-between mb-1">
                  <span class="text-success">Entrada:</span>
                  <span class="fw-bold text-success">- {{ fmt(form.valor_entrada) }}</span>
                </div>
                <div v-if="form.valor_entrada > 0 && faltante > 0" class="d-flex justify-content-between">
                  <span class="fw-bold text-warning">Faltante:</span>
                  <span class="fw-bold text-warning">{{ fmt(faltante) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Entrega -->
          <div class="card mb-3">
            <div class="card-body">
              <div class="form-check form-switch mb-3">
                <input v-model="form.tem_entrega" class="form-check-input" type="checkbox" style="width:2.5rem;height:1.25rem">
                <label class="form-check-label fw-bold ms-1">
                  <i class="bi bi-truck me-1"></i> Entrega?
                </label>
              </div>
              <div v-if="form.tem_entrega">
                <div class="mb-2">
                  <input v-model="form.logradouro" type="text" class="form-control form-control-sm"
                         :class="{ 'is-invalid': form.errors.logradouro }" placeholder="Rua, Av...">
                  <div v-if="form.errors.logradouro" class="invalid-feedback">{{ form.errors.logradouro }}</div>
                </div>
                <div class="row g-2 mb-2">
                  <div class="col-4">
                    <input v-model="form.numero" type="text" class="form-control form-control-sm" placeholder="Nº">
                  </div>
                  <div class="col-8">
                    <input v-model="form.complemento" type="text" class="form-control form-control-sm" placeholder="Complemento">
                  </div>
                </div>
                <div class="mb-2">
                  <input v-model="form.bairro" type="text" class="form-control form-control-sm" placeholder="Bairro">
                </div>
                <div class="row g-2 mb-2">
                  <div class="col-8">
                    <input v-model="form.cidade" type="text" class="form-control form-control-sm"
                           :class="{ 'is-invalid': form.errors.cidade }" placeholder="Cidade">
                    <div v-if="form.errors.cidade" class="invalid-feedback">{{ form.errors.cidade }}</div>
                  </div>
                  <div class="col-4">
                    <input v-model="form.estado" type="text" class="form-control form-control-sm" maxlength="2" placeholder="UF">
                  </div>
                </div>
                <div class="mb-2">
                  <input v-model="form.cep" type="text" class="form-control form-control-sm" placeholder="CEP">
                </div>
                <div>
                  <textarea v-model="form.obs_entrega" class="form-control form-control-sm" rows="2" placeholder="Observações da entrega"></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- Botão Salvar -->
          <div v-if="form.itens.length">
            <div v-if="form.errors.itens" class="alert alert-danger small">{{ form.errors.itens }}</div>
            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill" :disabled="form.processing">
              <i class="bi bi-check-circle me-2"></i>
              {{ form.processing ? 'Salvando...' : 'Confirmar Pedido' }}
            </button>
          </div>
        </div>
      </div>
    </form>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  precoBase: Object,
  adicionalCasca: Object,
  sabores: Object,
});

const chocolates = { ao_leite: 'Ao Leite', meio_amargo: 'Meio Amargo', branco: 'Branco' };
const chocolatesLabel = chocolates;

// Estado do configurador atual
const current = ref({
  tamanho: '',
  tipo_chocolate: '',
  tipo_casca: '',
  sabor_recheio: '',
  quantidade: 1,
});

// Preço calculado do item atual
const precoAtual = computed(() => {
  if (!current.value.tamanho) return 0;
  const base = props.precoBase[current.value.tamanho] || 0;
  const addCasca = props.adicionalCasca[current.value.tipo_casca] || 0;
  let addSabor = 0;
  for (const tier of Object.values(props.sabores)) {
    if (tier.itens.includes(current.value.sabor_recheio)) {
      addSabor = tier.adicional;
      break;
    }
  }
  return base + addCasca + addSabor;
});

// Formulário Inertia
const form = useForm({
  cliente_nome: '',
  cliente_telefone: '',
  itens: [],
  desconto: 0,
  valor_entrada: 0,
  forma_pagamento_entrada: 'pix',
  tem_entrega: false,
  logradouro: '',
  numero: '',
  complemento: '',
  bairro: '',
  cidade: '',
  estado: 'SP',
  cep: '',
  obs_entrega: '',
  observacoes: '',
});

// Subtotal e total do carrinho
const subtotal = computed(() => form.itens.reduce((s, i) => s + i.subtotal, 0));
const totalFinal = computed(() => Math.max(0, subtotal.value - (form.desconto || 0)));
const faltante = computed(() => Math.max(0, totalFinal.value - (form.valor_entrada || 0)));

function addItem() {
  const preco = precoAtual.value;
  const qtd = current.value.quantidade || 1;
  form.itens.push({
    tamanho: current.value.tamanho,
    tipo_chocolate: current.value.tipo_chocolate,
    tipo_casca: current.value.tipo_casca,
    sabor_recheio: current.value.sabor_recheio,
    quantidade: qtd,
    preco_unitario: preco,
    subtotal: preco * qtd,
  });
  // Reset configurador para próximo item
  current.value = { tamanho: '', tipo_chocolate: '', tipo_casca: '', sabor_recheio: '', quantidade: 1 };
}

function removeItem(idx) {
  form.itens.splice(idx, 1);
}

function submit() {
  form.post(route('pedidos.store'));
}

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function ucfirst(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }
</script>

<style scoped>
.check-badge-vue {
  position: absolute;
  top: 8px; right: 8px;
  background: var(--primary);
  color: #fff;
  border-radius: 50%;
  width: 22px; height: 22px;
  display: flex; align-items: center; justify-content: center;
  font-size: .75rem;
}
.option-card { position: relative; }
</style>
