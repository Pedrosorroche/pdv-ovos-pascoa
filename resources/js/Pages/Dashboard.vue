<template>
  <AppLayout>
    <h2 class="mb-1 fw-800" style="font-weight:800">Dashboard</h2>
    <p class="text-muted mb-4">Visão geral do negócio de ovos de páscoa</p>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#7c3aed,#6d28d9)">
          <i class="bi bi-bag-fill stat-icon"></i>
          <div class="stat-value">{{ totalPedidos }}</div>
          <div class="stat-label">Total de Pedidos</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
          <i class="bi bi-clock-fill stat-icon"></i>
          <div class="stat-value">{{ pedidosPendentes }}</div>
          <div class="stat-label">Pedidos Pendentes</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669)">
          <i class="bi bi-check-circle-fill stat-icon"></i>
          <div class="stat-value">{{ pedidosEntregues }}</div>
          <div class="stat-label">Entregues</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#2563eb)">
          <i class="bi bi-people-fill stat-icon"></i>
          <div class="stat-value">{{ totalClientes }}</div>
          <div class="stat-label">Clientes</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#ec4899,#db2777)">
          <i class="bi bi-egg-fill stat-icon"></i>
          <div class="stat-value">{{ totalOvosVendidos }}</div>
          <div class="stat-label">Ovos Vendidos</div>
        </div>
      </div>
    </div>

    <!-- Resumo Financeiro -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="text-muted small fw-bold mb-1">TOTAL EM VENDAS</div>
            <div class="fs-4 fw-bold text-primary">{{ fmt(totalVendas) }}</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="text-muted small fw-bold mb-1">TOTAL RECEBIDO</div>
            <div class="fs-4 fw-bold text-success">{{ fmt(totalReceitas) }}</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="text-muted small fw-bold mb-1">SALDO EM ABERTO</div>
            <div class="fs-4 fw-bold text-danger">{{ fmt(saldoAberto) }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <!-- Por Status -->
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header bg-white fw-bold"><i class="bi bi-pie-chart me-1"></i> Por Status</div>
          <div class="card-body">
            <div v-for="(total, status) in pedidosPorStatus" :key="status" class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge px-3 py-1" :class="'badge-status-' + status">{{ ucfirst(status) }}</span>
              <strong>{{ total }}</strong>
            </div>
            <p v-if="!Object.keys(pedidosPorStatus).length" class="text-muted small mb-0">Nenhum pedido ainda.</p>
          </div>
        </div>
      </div>
      <!-- Pedidos Recentes -->
      <div class="col-lg-8">
        <div class="card h-100">
          <div class="card-header bg-white fw-bold"><i class="bi bi-clock-history me-1"></i> Pedidos Recentes</div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Cliente</th><th>Valor</th><th>Status</th><th>Data</th></tr>
                </thead>
                <tbody>
                  <tr v-for="p in pedidosRecentes" :key="p.id">
                    <td class="text-muted small">{{ p.id }}</td>
                    <td><strong>{{ p.cliente_nome || p.cliente?.nome || '—' }}</strong></td>
                    <td>{{ fmt(p.valor_total) }}</td>
                    <td><span class="badge" :class="'badge-status-' + p.status">{{ ucfirst(p.status) }}</span></td>
                    <td class="text-muted small">{{ fmtDate(p.created_at) }}</td>
                  </tr>
                  <tr v-if="!pedidosRecentes.length">
                    <td colspan="5" class="text-center text-muted py-3">Nenhum pedido.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  totalPedidos: Number,
  pedidosPendentes: Number,
  pedidosEntregues: Number,
  totalClientes: Number,
  totalOvosVendidos: Number,
  totalReceitas: Number,
  totalVendas: Number,
  saldoAberto: Number,
  pedidosRecentes: Array,
  pedidosPorStatus: Object,
});

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
function fmtDate(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('pt-BR');
}
function ucfirst(str) {
  if (!str) return '';
  return str.charAt(0).toUpperCase() + str.slice(1);
}
</script>
