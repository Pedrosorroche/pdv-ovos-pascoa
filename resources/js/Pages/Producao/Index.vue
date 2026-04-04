<template>
  <AppLayout>
    <!-- Cabeçalho -->
    <div class="d-flex justify-content-between align-items-start mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">🏭 Controle de Produção</h2>
        <p class="text-muted mb-0 small">Marque os ovos conforme forem sendo produzidos</p>
      </div>
      <!-- Progresso geral -->
      <div class="text-end">
        <div class="fw-bold fs-5" style="color:var(--primary)">{{ totalProduzidos }} / {{ totalItens }}</div>
        <div class="text-muted small">ovos produzidos</div>
        <div class="progress mt-1" style="width:160px;height:8px;border-radius:99px">
          <div class="progress-bar" role="progressbar"
               :style="{ width: progressoGeral + '%', background: 'var(--primary)' }"></div>
        </div>
      </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
      <div class="card-body py-3">
        <form @submit.prevent="applyFilters" class="row g-2 align-items-end">
          <div class="col-md-3">
            <label class="form-label small fw-bold mb-1">Buscar cliente</label>
            <input v-model="search.busca" type="text" class="form-control form-control-sm" placeholder="Nome do cliente...">
          </div>
          <div class="col-md-2">
            <label class="form-label small fw-bold mb-1">Status do pedido</label>
            <select v-model="search.status" class="form-select form-select-sm">
              <option value="">Todos</option>
              <option value="pendente">Pendente</option>
              <option value="confirmado">Confirmado</option>
              <option value="aguardando_entrega">Aguardando Entrega</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label small fw-bold mb-1">Tamanho</label>
            <input v-model="search.tamanho" type="text" class="form-control form-control-sm" placeholder="P, M, G...">
          </div>
          <div class="col-md-2">
            <label class="form-label small fw-bold mb-1">Sabor / Recheio</label>
            <input v-model="search.sabor_recheio" type="text" class="form-control form-control-sm" placeholder="Brigadeiro...">
          </div>
          <div class="col-md-2">
            <div class="form-check mt-3">
              <input v-model="search.apenas_pendentes" class="form-check-input" type="checkbox" id="chkPendentes" true-value="1" false-value="">
              <label class="form-check-label small fw-bold" for="chkPendentes">Só pendentes</label>
            </div>
          </div>
          <div class="col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill flex-fill"><i class="bi bi-search"></i></button>
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" @click="clearFilters"><i class="bi bi-x-lg"></i></button>
          </div>
        </form>
      </div>
    </div>

    <!-- Lista de pedidos -->
    <div v-if="!pedidos.length" class="text-center py-5 text-muted">
      <i class="bi bi-inbox" style="font-size:3rem;opacity:.4"></i>
      <p class="mt-2">Nenhum pedido em produção.</p>
    </div>

    <div v-for="pedido in pedidos" :key="pedido.id" class="card mb-3">
      <!-- Cabeçalho do pedido -->
      <div class="card-header d-flex justify-content-between align-items-center py-2"
           :style="headerStyle(pedido)">
        <div class="d-flex align-items-center gap-3">
          <span class="fw-bold">#{{ pedido.id }} — {{ pedido.cliente_nome }}</span>
          <span v-if="pedido.cliente_telefone" class="text-muted small">{{ pedido.cliente_telefone }}</span>
          <span v-if="pedido.tem_entrega" class="badge bg-info text-dark rounded-pill" style="font-size:.7rem">
            <i class="bi bi-truck me-1"></i>Entrega
          </span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <!-- Barra de progresso do pedido -->
          <div class="d-flex align-items-center gap-2">
            <div class="progress" style="width:80px;height:6px;border-radius:99px">
              <div class="progress-bar bg-success" :style="{ width: progressoPedido(pedido) + '%' }"></div>
            </div>
            <span class="small fw-bold text-muted">
              {{ contaProduzidos(pedido) }}/{{ pedido.itens?.length || 0 }}
            </span>
          </div>
          <span class="badge rounded-pill" :class="statusClass(pedido.status)">
            {{ statusLabel(pedido.status) }}
          </span>
          <Link :href="route('pedidos.show', pedido.id)"
                class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Ver pedido">
            <i class="bi bi-eye"></i>
          </Link>
        </div>
      </div>

      <!-- Itens do pedido -->
      <div class="card-body p-0">
        <div v-for="(item, idx) in pedido.itens" :key="item.id"
             class="d-flex align-items-center gap-3 px-4 py-3"
             :class="{ 'item-produzido': item.produzido, 'border-top': idx > 0 }">

          <!-- Checkbox grande -->
          <button type="button"
                  class="btn-check-prod"
                  :class="{ done: item.produzido, loading: loadingItem === item.id }"
                  @click="toggleItem(pedido, item)"
                  :disabled="loadingItem === item.id">
            <span v-if="loadingItem === item.id" class="spinner-border spinner-border-sm"></span>
            <i v-else-if="item.produzido" class="bi bi-check-lg"></i>
            <i v-else class="bi bi-circle"></i>
          </button>

          <!-- Descrição do ovo -->
          <div class="flex-grow-1">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="fw-bold" :class="{ 'text-decoration-line-through text-muted': item.produzido }">
                {{ item.quantidade }}x
                <span v-if="item.tamanho">Ovo {{ item.tamanho }}</span>
              </span>
              <span v-if="item.tipo_chocolate" class="badge rounded-pill bg-light text-dark border" style="font-size:.75rem">
                🍫 {{ chocolateLabel(item.tipo_chocolate) }}
              </span>
              <span v-if="item.tipo_casca" class="badge rounded-pill bg-light text-dark border" style="font-size:.75rem">
                {{ item.tipo_casca === 'trufada' ? '✨' : '🟤' }} {{ ucfirst(item.tipo_casca) }}
              </span>
              <span v-if="item.sabor_recheio" class="badge rounded-pill" style="font-size:.75rem;background:var(--primary-light);color:var(--primary)">
                🍬 {{ item.sabor_recheio }}
              </span>
            </div>
            <div v-if="item.produzido && item.produzido_em" class="text-muted" style="font-size:.72rem;margin-top:2px">
              ✅ Produzido em {{ fmtDatetime(item.produzido_em) }}
            </div>
          </div>

          <!-- Preço unitário -->
          <div class="text-end text-muted small" style="min-width:70px">
            {{ fmt(item.preco_unitario) }}/un
          </div>
        </div>
      </div>

      <!-- Rodapé: observações -->
      <div v-if="pedido.observacoes" class="card-footer py-2 text-muted small">
        <i class="bi bi-chat-text me-1"></i> {{ pedido.observacoes }}
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
  pedidos:         Array,
  totalItens:      Number,
  totalProduzidos: Number,
  filters:         Object,
});

const search = reactive({
  busca:           props.filters?.busca || '',
  status:          props.filters?.status || '',
  tamanho:         props.filters?.tamanho || '',
  sabor_recheio:   props.filters?.sabor_recheio || '',
  apenas_pendentes: props.filters?.apenas_pendentes || '',
});

const loadingItem = ref(null);

// Estado local dos pedidos para atualização reativa sem reload de página
const pedidosLocal = ref(props.pedidos.map(p => ({
  ...p,
  itens: p.itens ? [...p.itens] : [],
})));

const progressoGeral = computed(() => {
  if (!props.totalItens) return 0;
  return Math.round((props.totalProduzidos / props.totalItens) * 100);
});

function progressoPedido(pedido) {
  const local = pedidosLocal.value.find(p => p.id === pedido.id);
  if (!local?.itens?.length) return 0;
  const prod = local.itens.filter(i => i.produzido).length;
  return Math.round((prod / local.itens.length) * 100);
}

function contaProduzidos(pedido) {
  const local = pedidosLocal.value.find(p => p.id === pedido.id);
  return local?.itens?.filter(i => i.produzido).length || 0;
}

async function toggleItem(pedido, item) {
  loadingItem.value = item.id;
  try {
    const { data } = await axios.patch(route('producao.toggle-item', item.id), {
      produzido: !item.produzido,
    });

    // Atualiza estado local
    const pedidoLocal = pedidosLocal.value.find(p => p.id === pedido.id);
    if (pedidoLocal) {
      const itemLocal = pedidoLocal.itens.find(i => i.id === item.id);
      if (itemLocal) {
        itemLocal.produzido   = data.produzido;
        itemLocal.produzido_em = data.produzido ? new Date().toISOString() : null;
      }
      pedidoLocal.status = data.pedido_status;
    }
  } finally {
    loadingItem.value = null;
  }
}

function applyFilters() {
  const params = Object.fromEntries(Object.entries(search).filter(([, v]) => v !== ''));
  router.get(route('producao.index'), params, { preserveState: true, replace: true });
}

function clearFilters() {
  Object.assign(search, { busca: '', status: '', tamanho: '', sabor_recheio: '', apenas_pendentes: '' });
  router.get(route('producao.index'), {}, { preserveState: true, replace: true });
}

const chocolates = { ao_leite: 'Ao Leite', meio_amargo: 'Meio Amargo', branco: 'Branco' };
function chocolateLabel(v) { return chocolates[v] || v; }
function ucfirst(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }

const statusMap = {
  pendente:           { label: 'Pendente',           cls: 'badge-status-pendente' },
  confirmado:         { label: 'Confirmado',         cls: 'badge-status-confirmado' },
  aguardando_entrega: { label: 'Aguardando Entrega', cls: 'badge-status-aguardando' },
  entregue:           { label: 'Entregue',           cls: 'badge-status-entregue' },
  cancelado:          { label: 'Cancelado',          cls: 'badge-status-cancelado' },
};
function statusLabel(s) {
  const local = pedidosLocal.value.find(p => p.status === s || true);
  return statusMap[s]?.label || s;
}
function statusClass(s) { return statusMap[s]?.cls || ''; }

function headerStyle(pedido) {
  const local = pedidosLocal.value.find(p => p.id === pedido.id);
  const status = local?.status || pedido.status;
  if (status === 'aguardando_entrega') return 'background:#d1fae5;border-color:#a7f3d0';
  if (status === 'confirmado') return 'background:#dbeafe;border-color:#bfdbfe';
  return 'background:#fef3c7;border-color:#fde68a';
}

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',');
}

function fmtDatetime(d) {
  if (!d) return '';
  return new Date(d).toLocaleString('pt-BR', { day:'2-digit', month:'2-digit', hour:'2-digit', minute:'2-digit' });
}
</script>

<style scoped>
.btn-check-prod {
  width: 38px; height: 38px;
  border-radius: 50%;
  border: 2px solid #d1d5db;
  background: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem;
  cursor: pointer;
  flex-shrink: 0;
  transition: all .15s ease;
  color: #9ca3af;
}
.btn-check-prod:hover { border-color: var(--primary); color: var(--primary); }
.btn-check-prod.done  { border-color: #10b981; background: #10b981; color: #fff; }
.btn-check-prod:disabled { opacity: .6; cursor: wait; }

.item-produzido { background: #f0fdf4; }
</style>
