<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Entregas</h2>
        <p class="text-muted mb-0 small">Controle de entregas em andamento</p>
      </div>
      <Link :href="route('entregas.create')" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-2"></i> Nova Entrega
      </Link>
    </div>

    <!-- Filtro status -->
    <div class="card mb-4">
      <div class="card-body py-3">
        <form @submit.prevent="applyFilter" class="row g-2 align-items-end">
          <div class="col-md-4">
            <label class="form-label small fw-bold mb-1">Status</label>
            <select v-model="search.status" class="form-select">
              <option value="">Todos</option>
              <option value="pendente">Pendente</option>
              <option value="saiu_para_entrega">Saiu p/ Entrega</option>
              <option value="entregue">Entregue</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary rounded-pill flex-fill">
              <i class="bi bi-filter me-1"></i> Filtrar
            </button>
            <Link :href="route('entregas.index')" class="btn btn-outline-secondary rounded-pill">
              <i class="bi bi-x-lg"></i>
            </Link>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div v-if="!entregas.data.length" class="text-center py-5 text-muted">
          <i class="bi bi-truck" style="font-size:3rem;opacity:.4"></i>
          <p class="mt-2 mb-0">Nenhuma entrega encontrada.</p>
        </div>

        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr style="background: linear-gradient(135deg,#6a0dad,#9b30d0); color:#fff">
                <th class="px-4 py-3">Cliente / Pedido</th>
                <th class="py-3">Endereço</th>
                <th class="py-3 text-center">Status</th>
                <th class="py-3 text-end px-4">Ações</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="entrega in entregas.data" :key="entrega.id">
                <td class="px-4">
                  <div class="fw-bold small">{{ entrega.pedido?.cliente_nome }}</div>
                  <Link :href="route('pedidos.show', entrega.pedido_id)" class="text-muted small" style="text-decoration:none">
                    Pedido #{{ entrega.pedido_id }}
                  </Link>
                </td>
                <td class="small">
                  <div>{{ entrega.logradouro }}, {{ entrega.numero }}</div>
                  <div class="text-muted">{{ entrega.bairro ? entrega.bairro + ' · ' : '' }}{{ entrega.cidade }}</div>
                </td>
                <td class="text-center">
                  <span class="badge rounded-pill" :class="statusClass(entrega.status)">
                    {{ statusLabel(entrega.status) }}
                  </span>
                </td>
                <td class="text-end px-4">
                  <div class="d-flex gap-1 justify-content-end">
                    <Link :href="route('entregas.show', entrega.id)" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Ver">
                      <i class="bi bi-eye"></i>
                    </Link>
                    <Link :href="route('entregas.edit', entrega.id)" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </Link>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="entregas.last_page > 1" class="card-footer d-flex justify-content-between align-items-center">
        <span class="text-muted small">{{ entregas.total }} entregas</span>
        <div class="d-flex gap-1">
          <template v-for="link in entregas.links" :key="link.label">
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
  </AppLayout>
</template>

<script setup>
import { reactive } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ entregas: Object, filters: Object });

const search = reactive({ status: props.filters?.status || '' });

function applyFilter() {
  router.get(route('entregas.index'), search, { preserveState: true, replace: true });
}

const statusMap = {
  pendente:          { label: 'Pendente',         cls: 'badge-status-pendente' },
  saiu_para_entrega: { label: 'Saiu p/ Entrega',  cls: 'badge-status-confirmado' },
  entregue:          { label: 'Entregue',          cls: 'badge-status-entregue' },
};
function statusLabel(s) { return statusMap[s]?.label || s; }
function statusClass(s) { return statusMap[s]?.cls || ''; }
</script>
