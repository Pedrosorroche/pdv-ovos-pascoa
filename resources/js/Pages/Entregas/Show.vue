<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Entrega #{{ entrega.id }}</h2>
        <p class="text-muted mb-0 small">Pedido #{{ entrega.pedido_id }} — {{ entrega.pedido?.cliente_nome }}</p>
      </div>
      <div class="d-flex gap-2">
        <Link :href="route('entregas.edit', entrega.id)" class="btn btn-outline-secondary rounded-pill px-3">
          <i class="bi bi-pencil me-1"></i> Editar
        </Link>
        <Link :href="route('entregas.index')" class="btn btn-outline-secondary rounded-pill px-3">
          <i class="bi bi-arrow-left me-1"></i> Voltar
        </Link>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-7">
        <!-- Endereço -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0 fw-bold"><i class="bi bi-geo-alt-fill me-2" style="color:var(--primary)"></i>Endereço de Entrega</h6>
          </div>
          <div class="card-body">
            <div class="row g-2 small">
              <div class="col-12">
                <span class="text-muted">Logradouro:</span>
                <strong class="ms-2">{{ entrega.logradouro }}, {{ entrega.numero }}
                  <span v-if="entrega.complemento" class="text-muted"> — {{ entrega.complemento }}</span>
                </strong>
              </div>
              <div v-if="entrega.bairro" class="col-md-6">
                <span class="text-muted">Bairro:</span>
                <strong class="ms-2">{{ entrega.bairro }}</strong>
              </div>
              <div class="col-md-6">
                <span class="text-muted">Cidade:</span>
                <strong class="ms-2">{{ entrega.cidade }} / {{ entrega.estado }}</strong>
              </div>
              <div v-if="entrega.cep" class="col-md-6">
                <span class="text-muted">CEP:</span>
                <strong class="ms-2">{{ entrega.cep }}</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- Observações -->
        <div v-if="entrega.observacoes" class="card">
          <div class="card-body">
            <h6 class="fw-bold mb-2"><i class="bi bi-chat-text me-2" style="color:var(--primary)"></i>Observações</h6>
            <p class="text-muted mb-0">{{ entrega.observacoes }}</p>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <!-- Status -->
        <div class="card mb-3">
          <div class="card-body text-center py-4">
            <h6 class="text-muted small mb-3">STATUS DA ENTREGA</h6>
            <span class="badge rounded-pill fs-6 px-4 py-2" :class="statusClass(entrega.status)">
              {{ statusLabel(entrega.status) }}
            </span>
            <div v-if="entrega.data_entrega" class="text-muted small mt-3">
              <i class="bi bi-calendar-check me-1"></i> Entregue em {{ dtBr(entrega.data_entrega) }}
            </div>
          </div>
        </div>

        <!-- Pedido -->
        <div class="card mb-3">
          <div class="card-header">
            <h6 class="mb-0 fw-bold"><i class="bi bi-bag-fill me-2" style="color:var(--primary)"></i>Pedido</h6>
          </div>
          <div class="card-body">
            <div class="fw-bold">{{ entrega.pedido?.cliente_nome }}</div>
            <div class="text-muted small mb-2">{{ entrega.pedido?.cliente_telefone || 'Sem telefone' }}</div>
            <Link :href="route('pedidos.show', entrega.pedido_id)" class="btn btn-sm btn-outline-primary rounded-pill px-3">
              Ver Pedido #{{ entrega.pedido_id }}
            </Link>
          </div>
        </div>

        <!-- Ação rápida -->
        <div v-if="entrega.status !== 'entregue'" class="card">
          <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightning-fill me-1" style="color:var(--primary)"></i>Atualizar Status</h6>
            <div class="d-grid gap-2">
              <button v-if="entrega.status === 'pendente'"
                      class="btn btn-warning rounded-pill"
                      @click="updateStatus('saiu_para_entrega')">
                <i class="bi bi-truck me-2"></i> Saiu para Entrega
              </button>
              <button v-if="entrega.status !== 'entregue'"
                      class="btn btn-success rounded-pill"
                      @click="updateStatus('entregue')">
                <i class="bi bi-check-circle me-2"></i> Marcar como Entregue
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ entrega: Object });

function updateStatus(status) {
  router.put(route('entregas.update', props.entrega.id), {
    ...props.entrega,
    status,
  });
}

function dtBr(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('pt-BR');
}

const statusMap = {
  pendente:          { label: 'Pendente',         cls: 'badge-status-pendente' },
  saiu_para_entrega: { label: 'Saiu p/ Entrega',  cls: 'badge-status-confirmado' },
  entregue:          { label: 'Entregue',          cls: 'badge-status-entregue' },
};
function statusLabel(s) { return statusMap[s]?.label || s; }
function statusClass(s) { return statusMap[s]?.cls || ''; }
</script>
