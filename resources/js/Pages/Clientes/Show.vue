<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="mb-0" style="font-weight:800">{{ cliente.nome }}</h2>
        <p class="text-muted small mb-0">{{ cliente.telefone }} {{ cliente.email ? '· ' + cliente.email : '' }}</p>
      </div>
      <div class="d-flex gap-2">
        <Link :href="route('clientes.edit', cliente.id)" class="btn btn-warning rounded-pill px-3">
          <i class="bi bi-pencil me-1"></i> Editar
        </Link>
        <Link :href="route('clientes.index')" class="btn btn-outline-secondary rounded-pill px-3">
          <i class="bi bi-arrow-left me-1"></i> Voltar
        </Link>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h6 class="fw-bold mb-3">Informações</h6>
            <p class="small mb-1"><strong>Nome:</strong> {{ cliente.nome }}</p>
            <p class="small mb-1"><strong>Telefone:</strong> {{ cliente.telefone || '—' }}</p>
            <p class="small mb-1"><strong>E-mail:</strong> {{ cliente.email || '—' }}</p>
            <p v-if="cliente.observacoes" class="small mb-0"><strong>Obs:</strong> {{ cliente.observacoes }}</p>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card">
          <div class="card-header fw-bold"><i class="bi bi-bag me-1"></i> Pedidos</div>
          <div class="card-body p-0">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr><th>#</th><th>Data</th><th>Total</th><th>Status</th><th></th></tr>
              </thead>
              <tbody>
                <tr v-for="p in cliente.pedidos" :key="p.id">
                  <td class="text-muted small">{{ p.id }}</td>
                  <td class="small">{{ fmtDate(p.created_at) }}</td>
                  <td>{{ fmt(p.valor_total) }}</td>
                  <td><span class="badge" :class="'badge-status-' + p.status">{{ ucfirst(p.status) }}</span></td>
                  <td>
                    <Link :href="route('pedidos.show', p.id)" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-eye"></i>
                    </Link>
                  </td>
                </tr>
                <tr v-if="!cliente.pedidos?.length">
                  <td colspan="5" class="text-center text-muted py-3">Nenhum pedido.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({ cliente: Object });

function fmt(val) { return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ','); }
function fmtDate(d) { return d ? new Date(d).toLocaleDateString('pt-BR') : '—'; }
function ucfirst(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }
</script>
