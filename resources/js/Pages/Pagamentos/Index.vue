<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Pagamentos</h2>
        <p class="text-muted mb-0 small">Histórico de todos os pagamentos</p>
      </div>
      <Link :href="route('pagamentos.create')" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-2"></i> Novo Pagamento
      </Link>
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div v-if="!pagamentos.data.length" class="text-center py-5 text-muted">
          <i class="bi bi-cash-stack" style="font-size:3rem;opacity:.4"></i>
          <p class="mt-2 mb-0">Nenhum pagamento registrado.</p>
        </div>

        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr style="background: linear-gradient(135deg,#6a0dad,#9b30d0); color:#fff">
                <th class="px-4 py-3">Data</th>
                <th class="py-3">Cliente / Pedido</th>
                <th class="py-3">Tipo</th>
                <th class="py-3">Forma</th>
                <th class="py-3 text-end">Valor</th>
                <th class="py-3 text-end px-4">Ações</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="pag in pagamentos.data" :key="pag.id">
                <td class="px-4 small text-muted">{{ dtBr(pag.data_pagamento) }}</td>
                <td>
                  <div class="fw-bold small">{{ pag.pedido?.cliente_nome }}</div>
                  <Link :href="route('pedidos.show', pag.pedido_id)" class="text-muted small" style="text-decoration:none">
                    Pedido #{{ pag.pedido_id }} <i class="bi bi-box-arrow-up-right" style="font-size:.7rem"></i>
                  </Link>
                </td>
                <td>
                  <span class="badge rounded-pill"
                        :class="pag.tipo === 'total' ? 'bg-success' : pag.tipo === 'entrada' ? 'bg-warning text-dark' : 'bg-info text-dark'">
                    {{ tiposLabels[pag.tipo] || pag.tipo }}
                  </span>
                </td>
                <td class="small">{{ formasLabels[pag.forma_pagamento] || pag.forma_pagamento }}</td>
                <td class="text-end fw-bold text-success">{{ fmt(pag.valor) }}</td>
                <td class="text-end px-4">
                  <div class="d-flex gap-1 justify-content-end">
                    <Link :href="route('pagamentos.edit', pag.id)" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </Link>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2"
                            title="Excluir" @click="confirmDelete(pag)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="pagamentos.last_page > 1" class="card-footer d-flex justify-content-between align-items-center">
        <span class="text-muted small">{{ pagamentos.total }} pagamentos</span>
        <div class="d-flex gap-1">
          <template v-for="link in pagamentos.links" :key="link.label">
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

    <!-- Modal -->
    <div v-if="deleteTarget" class="modal d-block" style="background:rgba(0,0,0,.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
          <div class="modal-header border-0">
            <h5 class="modal-title fw-bold">Confirmar Exclusão</h5>
            <button type="button" class="btn-close" @click="deleteTarget = null"></button>
          </div>
          <div class="modal-body">
            <p>Deseja remover o pagamento de <strong>{{ fmt(deleteTarget.valor) }}</strong>?</p>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-outline-secondary rounded-pill" @click="deleteTarget = null">Cancelar</button>
            <button class="btn btn-danger rounded-pill" @click="doDelete">
              <i class="bi bi-trash me-1"></i> Remover
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ pagamentos: Object, tiposLabels: Object, formasLabels: Object });

// Fallbacks para os labels caso não venham dos props (compatibilidade)
const tiposLabels = props.tiposLabels || { entrada: 'Entrada', total: 'Total', complemento: 'Complemento' };
const formasLabels = props.formasLabels || { dinheiro: 'Dinheiro', pix: 'PIX', cartao_credito: 'Cartão Crédito', cartao_debito: 'Cartão Débito', transferencia: 'Transferência' };

const deleteTarget = ref(null);

function confirmDelete(pag) { deleteTarget.value = pag; }
function doDelete() {
  router.delete(route('pagamentos.destroy', deleteTarget.value.id), {
    onFinish: () => { deleteTarget.value = null; },
  });
}

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function dtBr(d) {
  if (!d) return '—';
  return new Date(d + 'T00:00:00').toLocaleDateString('pt-BR');
}
</script>
