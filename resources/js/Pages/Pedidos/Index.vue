<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Pedidos</h2>
        <p class="text-muted mb-0 small">Gerencie todos os pedidos de ovos de páscoa</p>
      </div>
      <Link :href="route('pedidos.create')" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-2"></i> Novo Pedido
      </Link>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
      <div class="card-body py-3">
        <form @submit.prevent="applyFilters">
          <div class="row g-2 align-items-end mb-2">
            <div class="col-md-4">
              <label class="form-label small fw-bold mb-1">Buscar cliente</label>
              <input v-model="search.busca" type="text" class="form-control" placeholder="Nome do cliente...">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold mb-1">Status</label>
              <select v-model="search.status" class="form-select">
                <option value="">Todos os status</option>
                <option value="pendente">Pendente</option>
                <option value="confirmado">Confirmado</option>
                <option value="entregue">Entregue</option>
                <option value="cancelado">Cancelado</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label small fw-bold mb-1">Entrega</label>
              <select v-model="search.tem_entrega" class="form-select">
                <option value="">Todas</option>
                <option value="1">Com entrega</option>
                <option value="0">Retirada</option>
              </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary rounded-pill flex-fill">
                <i class="bi bi-search me-1"></i> Filtrar
              </button>
              <button type="button" class="btn btn-outline-secondary rounded-pill" @click="clearFilters">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
          </div>

          <!-- Filtros de produto -->
          <div class="row g-2 align-items-end pt-2 border-top">
            <div class="col-12 mb-1">
              <span class="small fw-bold text-muted"><i class="bi bi-funnel me-1"></i>Filtrar por características do ovo:</span>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold mb-1">📏 Tamanho</label>
              <select v-model="search.tamanho" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option v-for="t in opcoesParaFiltro.tamanhos" :key="t.codigo" :value="t.codigo">
                  {{ t.label }}
                </option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold mb-1">🍫 Chocolate</label>
              <select v-model="search.tipo_chocolate" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option v-for="c in opcoesParaFiltro.chocolates" :key="c.codigo" :value="c.codigo">
                  {{ c.label }}
                </option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold mb-1">🟤 Casca</label>
              <select v-model="search.tipo_casca" class="form-select form-select-sm">
                <option value="">Todas</option>
                <option v-for="c in opcoesParaFiltro.cascas" :key="c.codigo" :value="c.codigo">
                  {{ c.label }}
                </option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold mb-1">🍬 Sabor / Recheio</label>
              <select v-model="search.sabor_recheio" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option v-for="s in opcoesParaFiltro.sabores" :key="s" :value="s">{{ s }}</option>
              </select>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabela -->
    <div class="card">
      <div class="card-body p-0">
        <div v-if="!pedidos.data.length" class="text-center py-5 text-muted">
          <i class="bi bi-inbox" style="font-size:3rem;opacity:.4"></i>
          <p class="mt-2 mb-0">Nenhum pedido encontrado.</p>
          <Link :href="route('pedidos.create')" class="btn btn-primary rounded-pill px-4 mt-3">
            Criar Primeiro Pedido
          </Link>
        </div>

        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr style="background: linear-gradient(135deg,#6a0dad,#9b30d0); color:#fff">
                <th class="px-4 py-3">#</th>
                <th class="py-3">Cliente</th>
                <th class="py-3">Telefone</th>
                <th class="py-3 text-center">Itens</th>
                <th class="py-3 text-end">Total</th>
                <th class="py-3 text-center">Status</th>
                <th class="py-3 text-center">Entrega</th>
                <th class="py-3 text-end px-4">Ações</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="pedido in pedidos.data" :key="pedido.id">
                <td class="px-4 text-muted small">#{{ pedido.id }}</td>
                <td class="fw-bold">{{ pedido.cliente_nome }}</td>
                <td class="text-muted small">{{ pedido.cliente_telefone || '—' }}</td>
                <td class="text-center">
                  <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary)">
                    {{ pedido.itens?.length || 0 }} ovo{{ (pedido.itens?.length || 0) !== 1 ? 's' : '' }}
                  </span>
                </td>
                <td class="text-end fw-bold">
                  <span style="color:var(--primary)">{{ fmt(pedido.valor_final ?? pedido.valor_total) }}</span>
                  <div v-if="pedido.desconto > 0" class="text-muted small text-decoration-line-through">
                    {{ fmt(pedido.valor_total) }}
                  </div>
                </td>
                <td class="text-center">
                  <span class="badge rounded-pill" :class="statusClass(pedido.status)">
                    {{ statusLabel(pedido.status) }}
                  </span>
                </td>
                <td class="text-center">
                  <i v-if="pedido.tem_entrega" class="bi bi-truck-fill" style="color:var(--primary)" title="Com entrega"></i>
                  <i v-else class="bi bi-bag" style="color:#aaa" title="Retirada"></i>
                </td>
                <td class="text-end px-4">
                  <div class="d-flex gap-1 justify-content-end">
                    <Link :href="route('pedidos.show', pedido.id)" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Ver">
                      <i class="bi bi-eye"></i>
                    </Link>
                    <Link :href="route('pedidos.edit', pedido.id)" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </Link>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2"
                            title="Excluir" @click="confirmDelete(pedido)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Paginação -->
      <div v-if="pedidos.last_page > 1" class="card-footer d-flex justify-content-between align-items-center">
        <span class="text-muted small">{{ pedidos.total }} pedidos encontrados</span>
        <div class="d-flex gap-1">
          <template v-for="link in pedidos.links" :key="link.label">
            <Link v-if="link.url" :href="link.url"
                  class="btn btn-sm rounded-pill"
                  :class="link.active ? 'btn-primary' : 'btn-outline-secondary'"
                  v-html="link.label">
            </Link>
            <span v-else class="btn btn-sm btn-outline-secondary rounded-pill disabled" v-html="link.label"></span>
          </template>
        </div>
      </div>
    </div>

    <!-- Modal Delete -->
    <div v-if="deleteTarget" class="modal d-block" style="background:rgba(0,0,0,.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold">Confirmar Exclusão</h5>
            <button type="button" class="btn-close" @click="deleteTarget = null"></button>
          </div>
          <div class="modal-body">
            <p>Deseja realmente excluir o pedido <strong>#{{ deleteTarget.id }}</strong> de <strong>{{ deleteTarget.cliente_nome }}</strong>?</p>
            <p class="text-danger small"><i class="bi bi-exclamation-triangle me-1"></i>Esta ação não pode ser desfeita.</p>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-outline-secondary rounded-pill" @click="deleteTarget = null">Cancelar</button>
            <button class="btn btn-danger rounded-pill" @click="doDelete">
              <i class="bi bi-trash me-1"></i> Excluir
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ pedidos: Object, filters: Object, opcoesParaFiltro: Object });

const search = reactive({
  busca:          props.filters?.busca || '',
  status:         props.filters?.status || '',
  tamanho:        props.filters?.tamanho || '',
  tipo_chocolate: props.filters?.tipo_chocolate || '',
  tipo_casca:     props.filters?.tipo_casca || '',
  sabor_recheio:  props.filters?.sabor_recheio || '',
  tem_entrega:    props.filters?.tem_entrega ?? '',
});

const deleteTarget = ref(null);

function applyFilters() {
  // Remove chaves vazias para URL limpa
  const params = Object.fromEntries(Object.entries(search).filter(([, v]) => v !== ''));
  router.get(route('pedidos.index'), params, { preserveState: true, replace: true });
}

function clearFilters() {
  Object.assign(search, {
    busca: '', status: '', tamanho: '', tipo_chocolate: '', tipo_casca: '', sabor_recheio: '', tem_entrega: '',
  });
  router.get(route('pedidos.index'), {}, { preserveState: true, replace: true });
}

function confirmDelete(pedido) { deleteTarget.value = pedido; }

function doDelete() {
  router.delete(route('pedidos.destroy', deleteTarget.value.id), {
    onFinish: () => { deleteTarget.value = null; },
  });
}

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

const statusMap = {
  pendente:           { label: 'Pendente',           cls: 'badge-status-pendente' },
  confirmado:         { label: 'Confirmado',         cls: 'badge-status-confirmado' },
  aguardando_entrega: { label: 'Aguardando Entrega', cls: 'badge-status-aguardando' },
  entregue:           { label: 'Entregue',           cls: 'badge-status-entregue' },
  cancelado:          { label: 'Cancelado',          cls: 'badge-status-cancelado' },
};

function statusLabel(s) { return statusMap[s]?.label || s; }
function statusClass(s) { return statusMap[s]?.cls || ''; }
</script>
